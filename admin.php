p <?php
// Painel Administrativo / Provedor - MaxFibra Manaus
require_once 'db_connect.php';

// --- LOGICA DE EXPORTAÇÃO CSV ---
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    // Evita qualquer saída HTML anterior
    ob_end_clean();
    
    // Define os headers HTTP para download de arquivo CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="vendas_semanais.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Adiciona o BOM UTF-8 para compatibilidade perfeita com acentuação no Excel
    fwrite($output, "\xEF\xBB\xBF");
    
    // Cabeçalho das Colunas
    fputcsv($output, [
        'ID Cliente', 
        'Nome Cliente', 
        'Idade', 
        'Bairro', 
        'Renda Estimada', 
        'Data Contratação', 
        'Principal Uso', 
        'Nome Plano', 
        'Velocidade (Mbps)', 
        'Preço Mensal (R$)', 
        'Franquia de Dados', 
        'Categoria do Plano', 
        'Nota Satisfação', 
        'Comentário Feedback'
    ], ';');
    
    // Consulta os clientes com junção na tabela de planos
    try {
        $sql = "SELECT c.id, c.name, c.age, c.bairro, c.monthly_income, c.purchase_date, c.main_use, 
                       p.name AS plan_name, p.speed_mbps, p.price, p.data_cap_gb, p.category, 
                       c.feedback_score, c.feedback_comment 
                FROM clients c 
                INNER JOIN plans p ON c.plan_id = p.id 
                ORDER BY c.purchase_date DESC";
        $stmt = $pdo->query($sql);
        
        while ($row = $stmt->fetch()) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['age'],
                $row['bairro'],
                $row['monthly_income'],
                $row['purchase_date'],
                $row['main_use'],
                $row['plan_name'],
                $row['speed_mbps'],
                number_format($row['price'], 2, '.', ''), // Preço formatado com ponto decimal para o Python processar
                $row['data_cap_gb'],
                $row['category'],
                $row['feedback_score'],
                $row['feedback_comment']
            ], ';');
        }
    } catch (PDOException $e) {
        // Se houver erro, apenas silencia para não quebrar o CSV
    }
    
    fclose($output);
    exit();
}

// --- CONSULTAS E STATS PARA O PAINEL ---
$clients = [];
$total_clients = 0;
$total_revenue = 0.0;
$avg_feedback = 0.0;

try {
    // Carrega a listagem de clientes
    $sql = "SELECT c.*, p.name AS plan_name, p.price, p.speed_mbps 
            FROM clients c 
            INNER JOIN plans p ON c.plan_id = p.id 
            ORDER BY c.purchase_date DESC";
    $stmt = $pdo->query($sql);
    $clients = $stmt->fetchAll();
    
    // Total de clientes
    $total_clients = count($clients);
    
    // Estatísticas
    if ($total_clients > 0) {
        $sum_feedback = 0;
        foreach ($clients as $client) {
            $total_revenue += $client['price'];
            $sum_feedback += $client['feedback_score'];
        }
        $avg_feedback = round($sum_feedback / $total_clients, 1);
    }
} catch (PDOException $e) {
    die("Erro no banco de dados: " . $e->getMessage());
}

$view = $_GET['view'] ?? 'list';
$dashboard_file = 'dashboard_report.html';
$dashboard_exists = file_exists($dashboard_file);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Provedor | MaxFibra Manaus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Cabeçalho de Navegação -->
    <header>
        <div class="nav-container">
            <div class="logo-container">
                <img src="assets/logo.jpg" alt="MaxFibra Manaus Logo" class="logo-img">
                <span class="logo-text">MaxFibra</span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Planos</a></li>
                <li><a href="checkout.php">Contratar</a></li>
                <li><a href="admin.php" class="active">Painel do Provedor</a></li>
            </ul>
            <a href="checkout.php" class="btn-contact">Contratar Já</a>
        </div>
    </header>

    <div class="admin-container">
        
        <!-- Header da Página -->
        <div class="admin-header">
            <div>
                <h1 style="font-size: 32px; font-weight: 800; line-height: 1.2;">Painel do Provedor <span>MaxFibra</span></h1>
                <p style="color: var(--text-muted); font-size: 15px; margin-top: 5px;">Gerencie as vendas semanais, exporte dados e acesse análises estatísticas de Big Data.</p>
            </div>
            <div class="admin-actions">
                <a href="admin.php?export=csv" class="btn-action btn-csv">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    Exportar Vendas (.CSV)
                </a>
                
                <?php if ($view === 'dashboard'): ?>
                    <a href="admin.php" class="btn-action btn-python" style="background-color: var(--secondary);">
                        Ver Tabela de Vendas
                    </a>
                <?php else: ?>
                    <a href="admin.php?view=dashboard" class="btn-action btn-python">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        Acessar Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Indicadores Rápidos -->
        <div class="card-summary">
            <div class="stat-card">
                <div class="stat-label">Assinaturas Ativas</div>
                <div class="stat-value"><?php echo $total_clients; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Faturamento Recorrente Mensal (MRR)</div>
                <div class="stat-value">R$ <?php echo number_format($total_revenue, 2, ',', '.'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Média de Satisfação (Feedback)</div>
                <div class="stat-value" style="color: var(--primary);">
                    <?php echo $avg_feedback; ?> / 5.0
                </div>
            </div>
        </div>

        <?php if ($view === 'dashboard'): ?>
            <!-- SEÇÃO DO DASHBOARD INTEGRADO -->
            <div class="dashboard-frame-container">
                <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 15px;">Dashboard Analítico de <span>Big Data</span></h2>
                
                <?php if ($dashboard_exists): ?>
                    <iframe class="dashboard-iframe" src="<?php echo $dashboard_file; ?>?t=<?php echo time(); ?>"></iframe>
                <?php else: ?>
                    <div style="background-color: rgba(252, 191, 73, 0.1); border: 1px solid #fcbf49; color: #fcbf49; padding: 25px; border-radius: 12px; line-height: 1.6;">
                        <h4 style="margin-top: 0; font-size: 18px;">⚠️ Dashboard não encontrado!</h4>
                        <p>O arquivo HTML de dashboard ainda não foi gerado pelo processamento em Python.</p>
                        <p style="margin-top: 15px; font-size: 14px; color: var(--text-light);">
                            <strong>Como gerar o Dashboard:</strong><br>
                            1. Exportar o arquivo .CSV clicando no botão verde acima.<br>
                            2. Acessar a pasta do seu projeto via VS Code.<br>
                            3. Executar o script Python de tratamento e análise com o comando:<br>
                            <code style="background-color: #0b1120; padding: 4px 8px; border-radius: 4px; display: inline-block; margin-top: 5px; font-family: monospace;">python analytics/analyze.py</code>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- LISTA DE CLIENTES -->
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Idade</th>
                            <th>Bairro</th>
                            <th>Renda</th>
                            <th>Plano Contratado</th>
                            <th>Uso Principal</th>
                            <th>Nota (Feedback)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($clients)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 40px;">
                                    Nenhum cliente cadastrado no banco de dados. 
                                    <br><a href="checkout.php" style="color: var(--primary); text-decoration: none; font-weight: 600; margin-top: 10px; display: inline-block;">Clique aqui para contratar o primeiro plano</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><strong><?php echo date('d/m/Y', strtotime($client['purchase_date'])); ?></strong></td>
                                    <td><?php echo htmlspecialchars($client['name']); ?></td>
                                    <td><?php echo htmlspecialchars($client['age']); ?> anos</td>
                                    <td><?php echo htmlspecialchars($client['bairro']); ?></td>
                                    <td><?php echo htmlspecialchars($client['monthly_income']); ?></td>
                                    <td>
                                        <span style="color: var(--primary); font-weight: 500;">
                                            <?php echo htmlspecialchars($client['plan_name']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($client['main_use']); ?></td>
                                    <td>
                                        <span class="feedback-stars">
                                            <?php echo str_repeat('★', $client['feedback_score']) . str_repeat('☆', 5 - $client['feedback_score']); ?>
                                        </span>
                                        <?php if (!empty($client['feedback_comment'])): ?>
                                            <span class="feedback-text">"<?php echo htmlspecialchars($client['feedback_comment']); ?>"</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>

    <footer>
        <p>&copy; 2026 MaxFibra Manaus Provedor de Internet Ltda. Todos os direitos reservados. Projeto fictício acadêmico.</p>
    </footer>

</body>
</html>

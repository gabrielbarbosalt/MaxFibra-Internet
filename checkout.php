<?php
// Página de Contratação / Checkout - MaxFibra Manaus
require_once 'db_connect.php';

// Consulta todos os planos para o seletor do formulário
try {
    $stmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
    $plans = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao carregar os planos: " . htmlspecialchars($e->getMessage()));
}

// Verifica se há plano pré-selecionado via URL
$selected_plan_id = isset($_GET['plan_id']) ? (int)$_GET['plan_id'] : '';

$message = '';
$message_type = ''; // 'success' ou 'error'

// Processamento do formulário de contratação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
    $bairro = trim($_POST['bairro'] ?? '');
    $monthly_income = trim($_POST['monthly_income'] ?? '');
    $plan_id = isset($_POST['plan_id']) ? (int)$_POST['plan_id'] : 0;
    $purchase_date = trim($_POST['purchase_date'] ?? date('Y-m-d'));
    $main_use = trim($_POST['main_use'] ?? '');
    $feedback_score = isset($_POST['feedback_score']) ? (int)$_POST['feedback_score'] : 5;
    $feedback_comment = trim($_POST['feedback_comment'] ?? '');

    // Validações básicas
    if (empty($name) || $age <= 0 || empty($bairro) || empty($monthly_income) || $plan_id <= 0 || empty($purchase_date) || empty($main_use)) {
        $message = "Por favor, preencha todos os campos obrigatórios.";
        $message_type = "error";
    } else {
        try {
            // Inserção da venda simulada no banco de dados
            $sql = "INSERT INTO clients (name, age, bairro, monthly_income, plan_id, purchase_date, main_use, feedback_score, feedback_comment) 
                    VALUES (:name, :age, :bairro, :monthly_income, :plan_id, :purchase_date, :main_use, :feedback_score, :feedback_comment)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':age' => $age,
                ':bairro' => $bairro,
                ':monthly_income' => $monthly_income,
                ':plan_id' => $plan_id,
                ':purchase_date' => $purchase_date,
                ':main_use' => $main_use,
                ':feedback_score' => $feedback_score,
                ':feedback_comment' => $feedback_comment
            ]);

            $message = "🎉 Contratação realizada com sucesso como cliente real! Os dados foram salvos no banco de dados.";
            $message_type = "success";
            
            // Limpa o plano pré-selecionado pós envio com sucesso
            $selected_plan_id = '';
        } catch (PDOException $e) {
            $message = "Erro ao salvar os dados: " . $e->getMessage();
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contratação de Planos | MaxFibra Manaus</title>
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
                <li><a href="checkout.php" class="active">Contratar</a></li>
                <li><a href="admin.php">Painel do Provedor</a></li>
            </ul>
            <a href="checkout.php" class="btn-contact">Contratar Já</a>
        </div>
    </header>

    <div class="checkout-container">
        <div class="form-card">
            <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 10px; text-align: center;">Contratação <span>Simulada</span></h2>
            <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 30px; text-align: center;">Preencha os dados abaixo para simular o comportamento de um cliente real assinando um plano.</p>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Alerta do Simulador de Vendas Retroativas -->
            <div class="badge-simulador">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span><strong>Simulador Acadêmico:</strong> Você pode ajustar a data da compra no formulário abaixo para incluir vendas da semana passada!</span>
            </div>

            <form action="checkout.php" method="POST">
                <!-- Informações Básicas -->
                <div class="form-group">
                    <label for="name">Nome Completo do Cliente *</label>
                    <input type="text" id="name" name="name" required placeholder="Ex: Gisele Silva de Souza">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="age">Idade *</label>
                        <input type="number" id="age" name="age" min="18" max="100" required placeholder="Ex: 28">
                    </div>
                    <div class="form-group">
                        <label for="bairro">Bairro de Manaus *</label>
                        <select id="bairro" name="bairro" required>
                            <option value="">Selecione o Bairro...</option>
                            <option value="Adrianópolis">Adrianópolis</option>
                            <option value="Ponta Negra">Ponta Negra</option>
                            <option value="Flores">Flores</option>
                            <option value="Parque Dez">Parque Dez</option>
                            <option value="Cidade Nova">Cidade Nova</option>
                            <option value="Centro">Centro</option>
                            <option value="Aleixo">Aleixo</option>
                            <option value="Compensa">Compensa</option>
                            <option value="Alvorada">Alvorada</option>
                            <option value="Tarumã">Tarumã</option>
                            <option value="Japiim">Japiim</option>
                            <option value="São Geraldo">São Geraldo</option>
                        </select>
                    </div>
                </div>

                <!-- Perfil Sócio-Econômico -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="monthly_income">Renda Estimada *</label>
                        <select id="monthly_income" name="monthly_income" required>
                            <option value="">Selecione a Renda...</option>
                            <option value="Até R$ 2.000">Até R$ 2.000</option>
                            <option value="R$ 2.001 a R$ 5.000">R$ 2.001 a R$ 5.000</option>
                            <option value="R$ 5.001 a R$ 10.000">R$ 5.001 a R$ 10.000</option>
                            <option value="Acima de R$ 10.000">Acima de R$ 10.000</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="main_use">Principal Uso da Internet *</label>
                        <select id="main_use" name="main_use" required>
                            <option value="">Selecione o Uso...</option>
                            <option value="Home Office / Trabalho">Home Office / Trabalho</option>
                            <option value="Jogos Online">Jogos Online</option>
                            <option value="Streaming (Netflix, YouTube)">Streaming (Netflix, YouTube)</option>
                            <option value="Redes Sociais / Navegação">Redes Sociais / Navegação</option>
                        </select>
                    </div>
                </div>

                <!-- Escolha do Plano e Data Simulada -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="plan_id">Plano Contratado *</label>
                        <select id="plan_id" name="plan_id" required>
                            <option value="">Selecione o Plano...</option>
                            <?php foreach ($plans as $plan): ?>
                                <option value="<?php echo $plan['id']; ?>" <?php echo ($selected_plan_id == $plan['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($plan['name']); ?> - R$ <?php echo number_format($plan['price'], 2, ',', '.'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="purchase_date">Data da Contratação *</label>
                        <input type="date" id="purchase_date" name="purchase_date" required value="<?php echo date('Y-m-d'); ?>">
                        <small style="color: #fcbf49; font-size: 11px; display: block; margin-top: 4px;">Retroceda para a semana passada para gerar dados históricos!</small>
                    </div>
                </div>

                <!-- Feedback / Pesquisa de Satisfação -->
                <div class="form-group">
                    <label>Nota de Satisfação (Feedback Inicial de 1 a 5) *</label>
                    <div class="feedback-score-selector">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="score-option">
                                <input type="radio" id="score_<?php echo $i; ?>" name="feedback_score" value="<?php echo $i; ?>" <?php echo ($i === 5) ? 'checked' : ''; ?>>
                                <label for="score_<?php echo $i; ?>" class="score-label"><?php echo $i; ?></label>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="feedback_comment">Comentário de Feedback (Opcional)</label>
                    <textarea id="feedback_comment" name="feedback_comment" rows="3" placeholder="O que o cliente achou da velocidade, preço ou limites de franquia?"></textarea>
                </div>

                <button type="submit" class="btn-contact" style="width: 100%; padding: 16px; border-radius: 12px; font-size: 16px; margin-top: 10px;">Confirmar Contratação</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 MaxFibra Manaus Provedor de Internet Ltda. Todos os direitos reservados. Projeto fictício acadêmico.</p>
    </footer>

</body>
</html>

<?php
// Página Principal - MaxFibra Manaus
require_once 'db_connect.php';

// Consulta dos planos no banco de dados MySQL
try {
    $stmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
    $plans = $stmt->fetchAll();
} catch (PDOException $e) {
    // Se falhar, a conexão em db_connect.php já trata, mas por garantia:
    die("Erro ao carregar os planos: " . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaxFibra Manaus | A Melhor Internet Fibra da Região</title>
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
                <li><a href="index.php" class="active">Planos</a></li>
                <li><a href="checkout.php">Contratar</a></li>
                <li><a href="admin.php">Painel do Provedor</a></li>
            </ul>
            <a href="checkout.php" class="btn-contact">Contratar Já</a>
        </div>
    </header>

    <!-- Seção Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Internet de Ultravelocidade em <span>Manaus</span></h1>
            <p>Conecte sua casa ou empresa com o provedor que oferece 100% de estabilidade em Fibra Óptica, latência mínima para jogos e suporte técnico local especializado de alta performance.</p>
            <div class="hero-buttons">
                <a href="#planos" class="btn-contact">Ver Planos de Internet</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-circle"></div>
            <!-- Utiliza imagem estilizada por CSS e o logo do cliente -->
            <img src="assets/logo.jpg" alt="MaxFibra Tecnologia" class="hero-img-glow" style="max-height: 350px;">
        </div>
    </section>

    <!-- Vitrine de Planos (E-Commerce) -->
    <section class="plans-section" id="planos">
        <div class="section-header">
            <h2>Nossos Planos de <span>Fibra Óptica</span></h2>
            <p>Selecione a velocidade ideal para a sua necessidade. Sem pegadinhas, com ultravelocidade de upload e estabilidade máxima.</p>
        </div>

        <div class="plans-grid">
            <?php foreach ($plans as $plan): ?>
                <?php 
                    // Marca o plano de 500 Mega (Gamer) como destaque na vitrine
                    $isFeatured = ($plan['speed_mbps'] == 500); 
                ?>
                <div class="plan-card <?php echo $isFeatured ? 'featured' : ''; ?>">
                    <?php if ($isFeatured): ?>
                        <span class="plan-badge">Mais Vendido</span>
                    <?php endif; ?>

                    <div>
                        <div class="plan-category"><?php echo htmlspecialchars($plan['category']); ?></div>
                        <h3 class="plan-name"><?php echo htmlspecialchars($plan['name']); ?></h3>
                        
                        <div class="plan-price-box">
                            <span class="plan-price-currency">R$</span>
                            <span class="plan-price-value"><?php echo number_format($plan['price'], 2, ',', '.'); ?></span>
                            <span class="plan-price-period">/mês</span>
                        </div>

                        <ul class="plan-features">
                            <li>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <strong><?php echo htmlspecialchars($plan['speed_mbps']); ?> Mbps</strong> de Velocidade
                            </li>
                            <li>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Franquia: <strong><?php echo htmlspecialchars($plan['data_cap_gb']); ?></strong>
                            </li>
                            <li>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Fibra Óptica Gigabit
                            </li>
                            <li>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Wi-Fi de alta performance incluso
                            </li>
                        </ul>
                    </div>

                    <a href="checkout.php?plan_id=<?php echo $plan['id']; ?>" class="plan-btn">Contratar Plano</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Perguntas Frequentes (FAQ) -->
    <section class="faq-section">
        <div class="section-header">
            <h2>Perguntas <span>Frequentes</span></h2>
            <p>Tire suas dúvidas sobre o serviço de internet fibra óptica da MaxFibra Manaus.</p>
        </div>

        <div class="faq-grid">
            <div class="faq-card">
                <div class="faq-question">
                    Como funciona o processo de instalação em Manaus?
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="faq-answer">
                    A instalação é realizada por técnicos certificados da MaxFibra em até 48 horas úteis após a confirmação da contratação. Nós levamos a fibra óptica direto do poste para dentro de sua casa, garantindo velocidade e estabilidade reais.
                </div>
            </div>

            <div class="faq-card">
                <div class="faq-question">
                    O plano tem franquia de dados? O que acontece se eu ultrapassar?
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="faq-answer">
                    A maioria de nossos planos (100M, 500M e 1G) possui Franquia Ilimitada. Apenas o plano econômico Max Light (50M) possui uma franquia de 200 GB mensais. Caso ultrapasse a franquia, a velocidade é reduzida, o que nos ajuda a avaliar o perfil de uso de cada cliente para propor upgrades atrativos.
                </div>
            </div>

            <div class="faq-card">
                <div class="faq-question">
                    Vocês atendem todos os bairros de Manaus?
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="faq-answer">
                    Atendemos as principais regiões residenciais e comerciais de Manaus, incluindo bairros como Adrianópolis, Ponta Negra, Flores, Centro, Cidade Nova, Aleixo, Parque Dez, e adjacências. Consulte viabilidade técnica no momento da contratação!
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 MaxFibra Manaus Provedor de Internet Ltda. Todos os direitos reservados. Projeto fictício acadêmico.</p>
    </footer>

    <!-- Script para controle interativo do FAQ -->
    <script src="js/main.js"></script>
</body>
</html>

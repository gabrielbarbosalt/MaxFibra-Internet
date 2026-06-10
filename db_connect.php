<?php
// Arquivo de conexão com o Banco de Dados MySQL do XAMPP ou Fallback para SQLite local

$host = 'localhost';
$dbname = 'maxfibra_db';
$username = 'root';
$password = '';

try {
    // Inicialização da conexão PDO com charset utf8mb4 para MySQL
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Se MySQL falhar, tenta usar o SQLite como fallback local
    try {
        $sqlite_db = __DIR__ . '/maxfibra_db.sqlite';
        $pdo = new PDO("sqlite:" . $sqlite_db);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        // Ativa chaves estrangeiras no SQLite
        $pdo->exec("PRAGMA foreign_keys = ON;");
        
        // Cria tabela de Planos se não existir
        $pdo->exec("CREATE TABLE IF NOT EXISTS plans (
            id INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            speed_mbps INTEGER NOT NULL,
            price REAL NOT NULL,
            data_cap_gb TEXT NOT NULL,
            category TEXT NOT NULL
        )");
        
        // Cria tabela de Clientes se não existir
        $pdo->exec("CREATE TABLE IF NOT EXISTS clients (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            age INTEGER NOT NULL,
            bairro TEXT NOT NULL,
            monthly_income TEXT NOT NULL,
            plan_id INTEGER NOT NULL,
            purchase_date TEXT NOT NULL,
            main_use TEXT NOT NULL,
            feedback_score INTEGER NOT NULL,
            feedback_comment TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE RESTRICT
        )");
        
        // Popula os planos iniciais se a tabela plans estiver vazia
        $count = $pdo->query("SELECT COUNT(*) FROM plans")->fetchColumn();
        if ($count == 0) {
            $pdo->exec("INSERT INTO plans (id, name, speed_mbps, price, data_cap_gb, category) VALUES
                (1, 'Max Start 100 Mega', 100, 79.90, 'Ilimitado', 'Econômico'),
                (2, 'Max Gamer 500 Mega', 500, 119.90, 'Ilimitado', 'Gamer'),
                (3, 'Max Ultra 1 Giga', 1000, 199.90, 'Ilimitado', 'Premium'),
                (4, 'Max Light 50 Mega', 50, 59.90, '200 GB', 'Econômico')");
        }
    } catch (PDOException $sqlite_e) {
        // Caso ocorra falha de conexão em ambos
        echo '<div style="background-color: #ffdde1; border: 2px solid #ff4d6d; color: #c9184a; padding: 20px; font-family: sans-serif; border-radius: 8px; margin: 20px; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">';
        echo '<h3 style="margin-top: 0;">⚠️ Erro de Conexão com o Banco de Dados!</h3>';
        echo '<p>Não foi possível conectar ao banco de dados MySQL ou inicializar o banco de dados SQLite local.</p>';
        echo '<p style="font-size: 12px; color: #800f2f; margin-top: 15px; border-top: 1px solid #ffb3c1; padding-top: 10px;">';
        echo '<strong>Detalhes técnicos do erro MySQL:</strong> ' . htmlspecialchars($e->getMessage()) . '<br>';
        echo '<strong>Detalhes técnicos do erro SQLite:</strong> ' . htmlspecialchars($sqlite_e->getMessage());
        echo '</p>';
        echo '</div>';
        exit();
    }
}
?>


-- Script de Criação do Banco de Dados: MaxFibra Manaus
-- Para executar, abra o phpMyAdmin (http://localhost/phpmyadmin), vá na aba "SQL", cole este código e clique em "Executar".

CREATE DATABASE IF NOT EXISTS `maxfibra_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `maxfibra_db`;

-- 1. Criação da tabela de Planos
CREATE TABLE IF NOT EXISTS `plans` (
    `id` INT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `speed_mbps` INT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `data_cap_gb` VARCHAR(20) NOT NULL, -- "Ilimitado" ou quantidade em GB (ex: "200 GB")
    `category` VARCHAR(50) NOT NULL     -- "Econômico", "Gamer", "Premium"
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Inserção dos planos padrão
INSERT INTO `plans` (`id`, `name`, `speed_mbps`, `price`, `data_cap_gb`, `category`) VALUES
(1, 'Max Start 100 Mega', 100, 79.90, 'Ilimitado', 'Econômico'),
(2, 'Max Gamer 500 Mega', 500, 119.90, 'Ilimitado', 'Gamer'),
(3, 'Max Ultra 1 Giga', 1000, 199.90, 'Ilimitado', 'Premium'),
(4, 'Max Light 50 Mega', 50, 59.90, '200 GB', 'Econômico')
ON DUPLICATE KEY UPDATE 
    `name` = VALUES(`name`), 
    `speed_mbps` = VALUES(`speed_mbps`), 
    `price` = VALUES(`price`), 
    `data_cap_gb` = VALUES(`data_cap_gb`), 
    `category` = VALUES(`category`);

-- 3. Criação da tabela de Clientes (Contratações)
CREATE TABLE IF NOT EXISTS `clients` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `age` INT NOT NULL,
    `bairro` VARCHAR(100) NOT NULL,
    `monthly_income` VARCHAR(50) NOT NULL, -- Ex: "Até R$ 2.500", "R$ 2.500 - R$ 5.000", "R$ 5.000 - R$ 10.000", "Acima de R$ 10.000"
    `plan_id` INT NOT NULL,
    `purchase_date` DATE NOT NULL,
    `main_use` VARCHAR(50) NOT NULL,       -- Ex: "Home Office / Trabalho", "Jogos Online", "Streaming (Vídeos)", "Redes Sociais"
    `feedback_score` INT NOT NULL,         -- Nota de 1 a 5
    `feedback_comment` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

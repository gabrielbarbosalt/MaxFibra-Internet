# 📊 Projeto Integrador: MaxFibra Manaus - E-Commerce & Big Data

Este é um projeto acadêmico completo idealizado para demonstrar, de ponta a ponta, um ciclo moderno de engenharia e análise de dados (ETL - Extração, Transformação e Carga) voltado a tomadas de decisão estratégica em um provedor de internet fibra óptica em Manaus.

---

## 📂 Organização dos Diretórios no VS Code

Abra a pasta do projeto no VS Code. A estrutura estará organizada assim:

```
maxfibra-manaus/
├── assets/                     # Recursos visuais (logo da empresa)
│   ├── logo.jpg                # Logotipo enviado da MaxFibra Manaus
│   └── plots/                  # Gráficos de Big Data gerados pelo Python (.png)
├── css/
│   └── style.css               # Estilo visual premium da aplicação (Vanilla CSS)
├── js/
│   └── main.js                 # Scripts dinâmicos do front-end (FAQ interativo)
├── analytics/                  # Pipeline de Big Data & Processamento em Python
│   ├── analyze.py              # Script de leitura de dados, processamento e geração de gráficos
│   └── requirements.txt        # Bibliotecas Python (Pandas, Matplotlib, Seaborn, etc.)
├── db_connect.php              # Script PHP de conexão PDO com o MySQL do XAMPP
├── db_setup.sql                # Script de criação das tabelas e carga inicial de planos
├── index.php                   # Página principal (vitrine de planos de internet e FAQ)
├── checkout.php                # Tela de contratação (com simulador de data retroativa)
├── admin.php                   # Painel do Provedor (Listagem, exportador CSV e aba de Dashboard)
├── dashboard_report.html       # Relatório analítico final gerado automaticamente pelo Python
└── README.md                   # Este guia passo a passo
```

---

## 🛠️ Passo 1: Configuração do Banco de Dados no XAMPP

O XAMPP fornece localmente o servidor web Apache e o banco de dados MySQL de forma simplificada.

1. Abra o **XAMPP Control Panel** no seu notebook.
2. Clique no botão **Start** ao lado de **Apache** e também ao lado de **MySQL**. Ambos devem ficar com o fundo verde.
3. Abra seu navegador e acesse o painel administrativo do banco: [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
4. No menu superior do phpMyAdmin, clique na aba **SQL**.
5. Abra o arquivo `db_setup.sql` contido na pasta do projeto no VS Code, **copie todo o seu conteúdo** e cole-o na caixa de texto do phpMyAdmin.
6. Clique no botão **Executar** (ou **Go**), localizado no canto inferior direito.
   * *O banco de dados `maxfibra_db` será criado junto com as tabelas `plans` (já populada com 4 planos) e a tabela `clients`.*

---

## 🌐 Passo 2: Rodando o Site Localmente no XAMPP

Para que o Apache consiga processar o código PHP do site, os arquivos devem estar dentro do diretório do servidor local do XAMPP:

1. **Copie** a pasta inteira do seu projeto (`maxfibra-manaus` ou a pasta `minha luta` renomeada) para o diretório de hospedagem do XAMPP. Geralmente localizado em:
   `C:\xampp\htdocs\`
2. A pasta final deve ficar como `C:\xampp\htdocs\maxfibra-manaus`.
3. Abra o VS Code diretamente nessa pasta: `Arquivo -> Abrir Pasta -> C:\xampp\htdocs\maxfibra-manaus`.
4. Agora você pode acessar o site no seu navegador através do endereço:
   [http://localhost/maxfibra-manaus/index.php](http://localhost/maxfibra-manaus/index.php)

---

## 🖱️ Passo 3: Inserindo Dados e Simulando Compras Retroativas

O projeto foi construído para que o banco de dados inicie vazio de vendas. Você atuará como os clientes contratando os planos para gerar um histórico realista.

1. Acesse o site em [http://localhost/maxfibra-manaus/index.php](http://localhost/maxfibra-manaus/index.php).
2. Clique em **Contratar** no menu superior ou nos botões de contratação dos cartões de planos.
3. No formulário de contratação:
   * Insira dados demográficos variados (idade, bairro de Manaus, renda, principal uso da internet, feedback e nota).
   * **INSERÇÃO DE VENDAS DA SEMANA PASSADA:** No campo **Data da Contratação**, selecione uma data retroativa (ex: 7 a 10 dias atrás). Isso permite registrar dados da semana passada hoje mesmo.
4. Clique em **Confirmar Contratação**.
5. Repita o processo contratando de **5 a 10 vezes** com diferentes perfis para montar uma amostragem de dados interessante para a análise de Big Data (ex: insira jovens gamers em Adrianópolis, famílias nobres em Ponta Negra com planos Ultra, ou clientes de baixa renda assinando o plano Light limitado com feedbacks menores).

---

## 📄 Passo 4: Gerando o primeiro arquivo .CSV

Com os dados de contratação inseridos, é hora de extrair as informações para processamento:

1. Acesse o **Painel do Provedor** no menu superior do site (ou vá direto para [http://localhost/maxfibra-manaus/admin.php](http://localhost/maxfibra-manaus/admin.php)).
2. Você verá a lista com todos os clientes simulados cadastrados e os indicadores financeiros em tempo real.
3. Clique no botão verde **Exportar Vendas (.CSV)**.
4. O navegador fará o download imediato do arquivo `vendas_semanais.csv`.
5. **Mova ou salve** esse arquivo baixado diretamente na raiz da pasta do seu projeto no VS Code (`C:\xampp\htdocs\maxfibra-manaus\vendas_semanais.csv`).

---

## 🐍 Passo 5: Executando a Análise de Big Data com Python no VS Code

O script em Python lerá as vendas e feedbacks, efetuará o processamento e tratamento analítico dos dados com Pandas e gerará gráficos estatísticos do Seaborn.

1. Abra o terminal integrado no seu VS Code (`Ctrl + '` ou `Terminal -> Novo Terminal`).
2. É altamente recomendado criar um ambiente virtual Python para isolar as bibliotecas:
   ```bash
   python -m venv venv
   ```
3. Ative o ambiente virtual:
   * No Windows PowerShell:
     ```bash
     .\venv\Scripts\Activate.ps1
     ```
     *(Se receber um erro de permissão de execução de scripts no PowerShell, execute `Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass` antes do comando de ativação)*
   * No Prompt de Comando (CMD) do Windows:
     ```bash
     .\venv\Scripts\activate.bat
     ```
4. Instale as bibliotecas requeridas:
   ```bash
   pip install -r analytics/requirements.txt
   ```
5. Execute o script de Big Data Python:
   ```bash
   python analytics/analyze.py
   ```
6. O script identificará os dados (conectando diretamente ao MySQL ou lendo o CSV importado), gerará os insights analíticos e salvará os gráficos na pasta `assets/plots/`. 
7. Em seguida, ele compilará um dashboard web atualizado em `dashboard_report.html`.

---

## 📊 Passo 6: Visualizando o Dashboard no Site

1. Volte ao navegador no Painel do Provedor: [http://localhost/maxfibra-manaus/admin.php](http://localhost/maxfibra-manaus/admin.php).
2. Clique no botão roxo **Acessar Dashboard** (ou vá em [http://localhost/maxfibra-manaus/admin.php?view=dashboard](http://localhost/maxfibra-manaus/admin.php?view=dashboard)).
3. Pronto! O dashboard gerado pelo pipeline Python contendo gráficos de receita por plano, satisfação por dados limitados vs. ilimitados, bairros mais rentáveis de Manaus e recomendações estratégicas de otimização de ofertas será exibido em um painel integrado.

---

## 🎓 Conceitos Acadêmicos Ensinados no Projeto

Este projeto é excelente para demonstração em sala de aula de tópicos fundamentais:
* **Banco de Dados Relacional (SQL)**: Modelagem Entidade-Relacionamento, Chaves Primárias, Chaves Estrangeiras, Restrições de Integridade Relacional e Junções (INNER JOIN).
* **Engenharia Web**: Arquitetura Cliente-Servidor local, manipulação de requisições POST/GET, tratamento dinâmico de formulários, compatibilidade de codificação (BOM UTF-8) e geração sob demanda de planilhas CSV.
* **Pipeline de Big Data (ETL)**:
  * **Extração (E)**: Leitura de dados transacionais estruturados do MySQL e arquivos tabulares CSV.
  * **Transformação (T)**: Tratamento de tipos de dados, limpeza de ruídos, junções lógicas e agregações estatísticas avançadas via **Pandas**.
  * **Carga (L)**: Renderização e compilação de resultados analíticos estruturados em relatórios web integrados.
* **Visualização de Dados**: Gráficos estatísticos de barras, mapas de calor (Heatmaps de matriz de correlação de caso de uso vs plano) e boxplots usando **Seaborn** e **Matplotlib**.
* **Tomada de Decisão com Dados (Business Intelligence)**: Identificação empírica de insatisfação por limites de franquia (análise do Plano Light de 50 Mega) e otimização de preços de planos de acordo com o bairro e o perfil financeiro do cliente.

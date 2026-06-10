#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Script de Big Data & Analytics - MaxFibra Manaus
Este script realiza o tratamento de dados de clientes/vendas, gera insights estatísticos 
e compila um dashboard interativo integrado ao site e-commerce.
"""

import os
import sys
import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns

# Configuração de estilo dos gráficos para combinar com a identidade visual (Escuro/Ciano/Roxo)
plt.style.use('dark_background')
sns.set_theme(style="dark", palette="muted")
plt.rcParams.update({
    'grid.color': '#1e293b',
    'axes.facecolor': '#0d1527',
    'figure.facecolor': '#0a0e17',
    'text.color': '#f8fafc',
    'axes.labelcolor': '#94a3b8',
    'xtick.color': '#94a3b8',
    'ytick.color': '#94a3b8',
    'font.family': 'sans-serif'
})

# Paleta de cores customizada baseada no logotipo da MaxFibra
CORES_MAXFIBRA = ['#00d2ff', '#0066ff', '#9d4edd', '#ff007f', '#10b981']

def carregar_dados():
    """Tenta carregar os dados do banco de dados MySQL ou cai para o CSV exportado."""
    print("=== MAXFIBRA ANALYTICS: Iniciando Carregamento de Dados ===")
    
    # 1. Tentar conectar ao MySQL do XAMPP
    try:
        import mysql.connector
        print("Tentando conexão direta com o MySQL (localhost)...")
        conn = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="maxfibra_db"
        )
        query = """
            SELECT c.id, c.name, c.age, c.bairro, c.monthly_income, c.purchase_date, c.main_use, 
                   p.name AS plan_name, p.speed_mbps, p.price, p.data_cap_gb, p.category AS plan_category, 
                   c.feedback_score, c.feedback_comment 
            FROM clients c 
            INNER JOIN plans p ON c.plan_id = p.id
        """
        df = pd.read_sql(query, conn)
        conn.close()
        print("✓ Dados carregados com sucesso diretamente do MySQL!")
        return df, "Banco de Dados MySQL"
    except Exception as db_err:
        print(f"⚠️ Não foi possível conectar ao MySQL local: {db_err}")
        
    # 1.5. Tentar conectar ao SQLite (local)
    try:
        import sqlite3
        sqlite_paths = ["maxfibra_db.sqlite", "../maxfibra_db.sqlite"]
        for p in sqlite_paths:
            if os.path.exists(p):
                print(f"Tentando conexão direta com o SQLite ({p})...")
                conn = sqlite3.connect(p)
                query = """
                    SELECT c.id, c.name, c.age, c.bairro, c.monthly_income, c.purchase_date, c.main_use, 
                           p.name AS plan_name, p.speed_mbps, p.price, p.data_cap_gb, p.category AS plan_category, 
                           c.feedback_score, c.feedback_comment 
                    FROM clients c 
                    INNER JOIN plans p ON c.plan_id = p.id
                """
                df = pd.read_sql(query, conn)
                conn.close()
                print("✓ Dados carregados com sucesso diretamente do SQLite!")
                return df, "Banco de Dados SQLite (Local)"
    except Exception as sqlite_err:
        print(f"⚠️ Não foi possível conectar ao SQLite local: {sqlite_err}")
        
    # 2. Tentar carregar do arquivo CSV exportado
    csv_paths = [
        "vendas_semanais.csv",
        "../vendas_semanais.csv",
        "analytics/vendas_semanais.csv"
    ]
    
    for path in csv_paths:
        if os.path.exists(path):
            try:
                print(f"Tentando ler arquivo CSV: {path}...")
                # UTF-8 com BOM (utf-8-sig) e delimitador ';' conforme gerado pelo PHP
                df = pd.read_csv(path, sep=';', encoding='utf-8-sig')
                
                # Padroniza nomes de colunas para coincidir com o MySQL
                col_mapping = {
                    'ID Cliente': 'id',
                    'Nome Cliente': 'name',
                    'Idade': 'age',
                    'Bairro': 'bairro',
                    'Renda Estimada': 'monthly_income',
                    'Data Contratação': 'purchase_date',
                    'Principal Uso': 'main_use',
                    'Nome Plano': 'plan_name',
                    'Velocidade (Mbps)': 'speed_mbps',
                    'Preço Mensal (R$)': 'price',
                    'Franquia de Dados': 'data_cap_gb',
                    'Categoria do Plano': 'plan_category',
                    'Nota Satisfação': 'feedback_score',
                    'Comentário Feedback': 'feedback_comment'
                }
                df = df.rename(columns=col_mapping)
                print(f"✓ Dados carregados com sucesso do arquivo CSV local: {path}!")
                return df, f"Arquivo CSV ({path})"
            except Exception as csv_err:
                print(f"Erro ao ler CSV {path}: {csv_err}")
                
    # Se ambos falharem, encerra o script com erro claro
    print("\n❌ ERRO CRÍTICO: Nenhuma fonte de dados encontrada!")
    print("Por favor, certifique-se de que:")
    print("1. O MySQL está rodando no XAMPP e o banco 'maxfibra_db' está configurado.")
    print("OU")
    print("2. Você exportou a planilha 'vendas_semanais.csv' no Painel do Provedor e a salvou na raiz do projeto.")
    sys.exit(1)

def processar_e_analisar(df):
    """Tratamento dos dados e geração de insights estatísticos."""
    print("\n=== TRATAMENTO E ANÁLISE DE DADOS (PANDAS) ===")
    
    # Tratamento de Tipos
    df['purchase_date'] = pd.to_datetime(df['purchase_date'])
    df['age'] = df['age'].astype(int)
    df['price'] = df['price'].astype(float)
    df['feedback_score'] = df['feedback_score'].astype(int)
    
    # Exibe informações gerais no terminal
    print(f"Total de registros carregados: {len(df)}")
    print(f"Faturamento mensal total registrado: R$ {df['price'].sum():.2f}")
    print(f"Média geral de satisfação do cliente: {df['feedback_score'].mean():.2f} / 5")
    
    # Cria diretório de plots se não existir
    # O script roda dentro da pasta 'analytics' ou na raiz, vamos garantir o caminho correto para o site
    root_dir = ""
    if os.path.exists("assets"):
        root_dir = ""
    elif os.path.exists("../assets"):
        root_dir = "../"
    else:
        os.makedirs("assets/plots", exist_ok=True)
        
    plots_dir = os.path.join(root_dir, "assets/plots")
    os.makedirs(plots_dir, exist_ok=True)
    
    # ---- PLOT 1: Receita e Volume por Plano ----
    plt.figure(figsize=(10, 6))
    plan_revenue = df.groupby('plan_name')['price'].sum().sort_values(ascending=False).reset_index()
    
    ax = sns.barplot(
        x='price', 
        y='plan_name', 
        data=plan_revenue, 
        palette=CORES_MAXFIBRA, 
        hue='plan_name',
        legend=False
    )
    plt.title('Faturamento Total por Plano de Internet (R$)', fontsize=16, fontweight='bold', pad=15)
    plt.xlabel('Faturamento Acumulado (R$)', fontsize=12)
    plt.ylabel('')
    
    # Adiciona rótulos de valores nas barras
    for container in ax.containers:
        ax.bar_label(container, fmt='R$ %.2f', padding=10, color='#f8fafc', fontsize=10, weight='bold')
        
    plt.tight_layout()
    plt.savefig(os.path.join(plots_dir, 'revenue_by_plan.png'), dpi=150)
    plt.close()
    
    # ---- PLOT 2: Média de Satisfação por Plano (Impacto da Franquia de Dados) ----
    plt.figure(figsize=(10, 5))
    # Calcula satisfação média
    plan_feedback = df.groupby(['plan_name', 'data_cap_gb'])['feedback_score'].mean().reset_index()
    plan_feedback = plan_feedback.sort_values(by='feedback_score', ascending=False)
    
    # Define cores para destacar planos limitados
    colors = ['#ef476f' if 'GB' in cap else '#00d2ff' for cap in plan_feedback['data_cap_gb']]
    
    ax = sns.barplot(
        x='feedback_score', 
        y='plan_name', 
        data=plan_feedback, 
        palette=colors,
        hue='plan_name',
        legend=False
    )
    plt.axvline(x=3.0, color='#f43f5e', linestyle='--', alpha=0.5, label='Meta Mínima (3.0)')
    plt.title('Média de Satisfação por Plano (Escala 1 a 5)', fontsize=16, fontweight='bold', pad=15)
    plt.xlabel('Nota de Satisfação (Média)', fontsize=12)
    plt.ylabel('')
    plt.xlim(0, 5.2)
    
    for container in ax.containers:
        ax.bar_label(container, fmt='%.1f ★', padding=10, color='#f8fafc', fontsize=10, weight='bold')
        
    plt.tight_layout()
    plt.savefig(os.path.join(plots_dir, 'satisfaction_by_plan.png'), dpi=150)
    plt.close()
    
    # ---- PLOT 3: Distribuição Geográfica (Assinaturas por Bairro de Manaus) ----
    plt.figure(figsize=(10, 6))
    bairro_counts = df['bairro'].value_counts().reset_index()
    bairro_counts.columns = ['bairro', 'contagem']
    
    ax = sns.barplot(
        x='contagem', 
        y='bairro', 
        data=bairro_counts, 
        palette='Blues_r', 
        hue='bairro',
        legend=False
    )
    plt.title('Distribuição de Clientes por Bairro em Manaus', fontsize=16, fontweight='bold', pad=15)
    plt.xlabel('Quantidade de Clientes Ativos', fontsize=12)
    plt.ylabel('')
    
    for container in ax.containers:
        ax.bar_label(container, fmt='%d', padding=5, color='#f8fafc', fontsize=10)
        
    plt.tight_layout()
    plt.savefig(os.path.join(plots_dir, 'subscriptions_by_bairro.png'), dpi=150)
    plt.close()

    # ---- PLOT 4: Perfil de Uso por Categoria de Plano ----
    plt.figure(figsize=(10, 6))
    # Cria uma tabela cruzada entre uso principal e plano
    cross_tab = pd.crosstab(df['main_use'], df['plan_name'], normalize='index') * 100
    
    sns.heatmap(
        cross_tab, 
        annot=True, 
        fmt=".1f", 
        cmap="Blues", 
        cbar_kws={'label': 'Porcentagem de Uso (%)'},
        linewidths=.5,
        annot_kws={"weight": "bold"}
    )
    plt.title('Mapa de Calor: Principal Uso vs. Plano Escolhido (%)', fontsize=16, fontweight='bold', pad=15)
    plt.xlabel('Plano Contratado', fontsize=12)
    plt.ylabel('Caso de Uso Principal', fontsize=12)
    plt.tight_layout()
    plt.savefig(os.path.join(plots_dir, 'use_by_plan.png'), dpi=150)
    plt.close()
    
    print("✓ Todos os gráficos estatísticos foram salvos em assets/plots/!")
    return df, root_dir

def gerar_dashboard_html(df, source_name, root_dir):
    """Gera o arquivo dashboard_report.html com base nos dados e gráficos gerados."""
    
    # Cálculo de métricas-chave (KPIs)
    total_clientes = len(df)
    mrr = df['price'].sum()
    media_feedback = df['feedback_score'].mean()
    
    # Cálculo de Insights Automáticos baseados em Dados (Big Data)
    insights = []
    
    # 1. Análise do plano com limite de dados
    plano_light = df[df['data_cap_gb'].str.contains('GB', na=False)]
    plano_ilimitado = df[~df['data_cap_gb'].str.contains('GB', na=False)]
    
    if not plano_light.empty and not plano_ilimitado.empty:
        media_light = plano_light['feedback_score'].mean()
        media_ilimitado = plano_ilimitado['feedback_score'].mean()
        diff = media_ilimitado - media_light
        if diff > 0.5:
            insights.append(
                f"<strong>Alerta de Franquia:</strong> Clientes com planos ilimitados registram satisfação significativamente maior (+{diff:.1f} estrelas) do que aqueles com planos limitados (ex: Max Light {plano_light['plan_name'].iloc[0]}). Isso indica que a franquia de dados causa gargalos e insatisfação no uso diário."
            )
        else:
            insights.append(
                "<strong>Satisfação Equilibrada:</strong> A satisfação geral entre os planos ilimitados e limitados é semelhante, indicando que o limite atual é suficiente para perfis básicos de uso."
            )
            
    # 2. Correlação de Uso / Perfil Gamer
    jogadores = df[df['main_use'] == 'Jogos Online']
    if not jogadores.empty:
        plano_gamer_pref = jogadores['plan_name'].value_counts().index[0]
        porcentagem = (jogadores['plan_name'] == plano_gamer_pref).mean() * 100
        insights.append(
            f"<strong>Perfil Gamer:</strong> {porcentagem:.1f}% dos clientes cujo principal uso é 'Jogos Online' assinam o plano <strong>{plano_gamer_pref}</strong>. Campanhas focadas em jogos eletrônicos devem focar no público de bairros residenciais com alta densidade de jovens."
        )
        
    # 3. Análise Geográfica de Manaus
    bairro_receita = df.groupby('bairro')['price'].sum().sort_values(ascending=False)
    if len(bairro_receita) > 0:
        bairro_top = bairro_receita.index[0]
        insights.append(
            f"<strong>Foco de Rentabilidade:</strong> O bairro <strong>{bairro_top}</strong> é o campeão em receita acumulada para a MaxFibra Manaus, gerando R$ {bairro_receita.iloc[0]:.2f} mensais. Investir em expansão de rede secundária e panfletagem neste bairro garantirá alta taxa de conversão."
        )
        
    # 4. Análise de Faixa de Renda
    if 'monthly_income' in df.columns:
        renda_alta = df[df['monthly_income'].isin(['R$ 5.001 a R$ 10.000', 'Acima de R$ 10.000'])]
        if not renda_alta.empty:
            plano_pref = renda_alta['plan_name'].value_counts().index[0]
            insights.append(
                f"<strong>Poder de Compra:</strong> Clientes de faixas de renda superiores (acima de R$ 5.000) preferem o plano <strong>{plano_pref}</strong>. A oferta de planos Premium deve ser priorizada para bairros como Adrianópolis e Ponta Negra."
            )

    # Recomendações Estratégicas Baseadas em Dados
    recomendacoes = [
        "Ajustar o preço do plano 'Max Light 50 Mega' ou aumentar sua franquia de dados de 200GB para 300GB, visto que limites de franquia reduzem a satisfação geral do cliente.",
        "Promover vendas casadas (Up-sell) para clientes de planos básicos em bairros de classe média/alta que utilizam internet para 'Streaming', sugerindo a migração para o plano 'Max Gamer 500 Mega'.",
        "Implementar campanhas de marketing geolocalizadas em Manaus com ofertas agressivas nos bairros com menor adesão, aproveitando a capacidade instalada da rede."
    ]

    # Criação do arquivo HTML final do Dashboard
    html_content = f"""<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Analítico de Big Data | MaxFibra Manaus</title>
    <style>
        body {{
            background-color: #0a0e17;
            color: #f8fafc;
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }}
        .header {{
            border-bottom: 2px solid #1e293b;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }}
        .header h1 {{
            font-size: 28px;
            margin: 0;
            font-weight: 800;
            background: linear-gradient(135deg, #00d2ff 0%, #9d4edd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }}
        .header p {{
            color: #94a3b8;
            margin: 5px 0 0 0;
            font-size: 14px;
        }}
        .kpis {{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }}
        .kpi-card {{
            background-color: #131b2e;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }}
        .kpi-label {{
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }}
        .kpi-value {{
            font-size: 28px;
            font-weight: 800;
            margin-top: 8px;
            color: #00d2ff;
        }}
        .grid-plots {{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 35px;
        }}
        @media (max-width: 768px) {{
            .grid-plots {{
                grid-template-columns: 1fr;
            }}
        }}
        .plot-card {{
            background-color: #131b2e;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }}
        .plot-card h3 {{
            margin: 0 0 15px 0;
            font-size: 16px;
            align-self: flex-start;
            color: #f8fafc;
            border-left: 3px solid #00d2ff;
            padding-left: 10px;
        }}
        .plot-img {{
            max-width: 100%;
            border-radius: 8px;
            height: auto;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }}
        .section-insights {{
            background: linear-gradient(135deg, #131b2e 0%, #1e293f 100%);
            border: 1px solid rgba(0, 210, 255, 0.2);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
        }}
        .section-insights h2 {{
            margin-top: 0;
            color: #00d2ff;
            font-size: 20px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }}
        .insight-list {{
            list-style: none;
            padding: 0;
            margin: 0;
        }}
        .insight-item {{
            margin-bottom: 18px;
            padding-left: 28px;
            position: relative;
            font-size: 15px;
            color: #e2e8f0;
        }}
        .insight-item::before {{
            content: "💡";
            position: absolute;
            left: 0;
            top: 0;
        }}
        .recom-item {{
            margin-bottom: 12px;
            padding-left: 28px;
            position: relative;
            font-size: 15px;
            color: #e2e8f0;
        }}
        .recom-item::before {{
            content: "🎯";
            position: absolute;
            left: 0;
            top: 0;
        }}
        .footer-info {{
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 50px;
            border-top: 1px solid #1e293b;
            padding-top: 15px;
        }}
    </style>
</head>
<body>

    <div class="header">
        <h1>Dashboard Estatístico de Big Data</h1>
        <p>Dados de análise extraídos de: <strong>{source_name}</strong> | Processado via Python & Pandas</p>
    </div>

    <!-- KPIs -->
    <div class="kpis">
        <div class="kpi-card">
            <div class="kpi-label">Volume de Contratações</div>
            <div class="kpi-value">{total_clientes}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Faturamento Recorrente Mensal</div>
            <div class="kpi-value">R$ {mrr:,.2f}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Média Geral de Satisfação</div>
            <div class="kpi-value">{media_feedback:.2f} / 5.0</div>
        </div>
    </div>

    <!-- Gráficos Gerados em Python -->
    <div class="grid-plots">
        <div class="plot-card">
            <h3>Faturamento Total por Plano</h3>
            <img class="plot-img" src="assets/plots/revenue_by_plan.png" alt="Faturamento por Plano">
        </div>
        <div class="plot-card">
            <h3>Média de Satisfação por Plano</h3>
            <img class="plot-img" src="assets/plots/satisfaction_by_plan.png" alt="Satisfação por Plano">
        </div>
        <div class="plot-card">
            <h3>Distribuição de Clientes por Bairro</h3>
            <img class="plot-img" src="assets/plots/subscriptions_by_bairro.png" alt="Clientes por Bairro">
        </div>
        <div class="plot-card">
            <h3>Mapa de Calor: Uso Principal vs. Plano Escolhido</h3>
            <img class="plot-img" src="assets/plots/use_by_plan.png" alt="Uso vs Plano">
        </div>
    </div>

    <!-- Insights do Processamento de Dados (Conclusões Acadêmicas) -->
    <div class="section-insights">
        <h2>📊 Insights de Big Data Extraídos</h2>
        <ul class="insight-list">
            {"".join(f'<li class="insight-item">{insight}</li>' for insight in insights)}
        </ul>
    </div>

    <!-- Recomendações Estratégicas para o Negócio -->
    <div class="section-insights" style="border-color: rgba(157, 78, 221, 0.25);">
        <h2 style="color: #9d4edd;">🎯 Recomendações de Otimização de Ofertas</h2>
        <ul class="insight-list">
            {"".join(f'<li class="recom-item">{recom}</li>' for recom in recomendacoes)}
        </ul>
    </div>

    <div class="footer-info">
        Relatório dinâmico gerado automaticamente. Projeto Integrador de Big Data - MaxFibra Manaus.
    </div>

</body>
</html>
"""
    
    # Salva o arquivo final na raiz do site para que o PHP consiga exibi-lo no iframe
    destination = os.path.join(root_dir, "dashboard_report.html")
    with open(destination, "w", encoding="utf-8") as f:
        f.write(html_content)
    print(f"✓ Dashboard HTML atualizado e salvo com sucesso em: {destination}!")

def main():
    try:
        # 1. Carrega dados de clientes do MySQL ou CSV
        df, source_name = carregar_dados()
        
        # 2. Processa dados e gera os plots
        df, root_dir = processar_e_analisar(df)
        
        # 3. Compila o dashboard e salva o HTML para o site
        gerar_dashboard_html(df, source_name, root_dir)
        
        print("\n=== SUCESSO: Processamento e tratamento de Big Data concluído! ===")
        print("Agora você pode recarregar o site e acessar o Painel Administrativo para ver o Dashboard!")
    except Exception as e:
        print(f"\n❌ Ocorreu um erro durante a execução: {e}")
        import traceback
        traceback.print_exc()

if __name__ == '__main__':
    main()

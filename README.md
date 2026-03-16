# 🩻 Radiologia - Portal Inteligente de Diagnóstico

[![Laravel](https://img.shields.io/badge/Laravel-Framework-red.svg)](https://laravel.com/)
[![Livewire](https://img.shields.io/badge/Livewire-Reativo-f06292.svg)](https://livewire.laravel.com/)
[![Sa%C3%BAde](https://img.shields.io/badge/Dom%C3%ADnio-Sa%C3%BAde%20|%20Radiologia-blue.svg)]()

Um portal especializado projetado para o acesso gerenciado a laudos radiológicos e dados de pacientes. Este sistema atua como uma interface segura para que a equipe médica interaja com bancos de dados clínicos e recupere informações diagnósticas.

## 🚀 Funcionalidades Principais

- **Acesso Seguro do Prestador:** Camada de autenticação dedicada para médicos e técnicos clínicos.
- **Dashboard Interativo:** Resumo em tempo real de tarefas diagnósticas e registros de pacientes.
- **Integração com Sistema MV:** Conectividade direta com o ERP Hospitalar MV para busca de resultados de radiologia.
- **Autenticação LDAP:** Suporte nativo para logins centralizados via AD/LDAP do hospital.

---

## ⚡ Destaques Técnicos

- **Componentes Reativos:** Usa Livewire para construir interfaces dinâmicas de busca e visualização de laudos.
- **Integridade Relacional:** Interações complexas com bancos de dados via Eloquent e SQL puro para otimizações em Oracle legado.
- **Arquitetura Limpa:** Separação clara de responsabilidades entre controllers, models e componentes de UI.

---

## 🛠️ Stack & Ferramentas

- **Core:** PHP 8.x, Laravel.
- **Interface:** Livewire, Tailwind CSS, Blade.
- **Conectividade:** Banco Oracle (via OCI), suporte a MySQL/PostgreSQL.
- **Qualidade:** Integrado com StyleCI e PHPUnit.

---

## 🚦 Como Iniciar

1. **Instalar:**
   ```bash
   composer install
   npm install && npm run dev
   ```
2. **Configurar:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Configuração de Banco:**
   Garanta que seu `.env` tenha as credenciais Oracle e configurações LDAP corretas.

---

## 📝 Licença

Projeto desenvolvido para demonstração de desenvolvimento especializado em HealthTech.

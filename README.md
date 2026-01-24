<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# 📝 Todo List em Laravel

Um sistema completo de gerenciamento de tarefas desenvolvido com PHP Laravel 11.

## 🚀 Demonstração
- **URL:** http://localhost:8000
- **Admin:** Não requer autenticação (CRUD aberto)

## 🛠️ Tecnologias
- **Backend:** PHP 8.2+, Laravel 11
- **Banco de Dados:** PostgreSQL
- **Frontend:** Bootstrap 5, Font Awesome
- **Ferramentas:** Composer, Node.js

## 📋 Funcionalidades
- ✅ CRUD completo de tarefas
- ✅ Marcar como concluída/pendente
- ✅ Sistema de prioridades (Baixa, Média, Alta)
- ✅ Data de vencimento com alertas
- ✅ Filtros automáticos (pendentes, atrasadas, concluídas)
- ✅ Interface responsiva e moderna
- ✅ Paginação de resultados
- ✅ Validação de formulários


## ⚡ Instalação Rápida

### Pré-requisitos
- PHP 8.2+
- Composer
- PostgreSQL 12+
- Node.js 18+ (opcional)

### Passo a Passo

1. **Clonar repositório**
```bash
git clone https://github.com/paulorsf29/ToDoList_PHP-Laravel.git
cd ToDoList_PHP-Laravel
```
### Configurar ambiente
```bash
cp .env.example .env
php artisan key:generate
```

### Configurar banco de dados
Edite o arquivo .env:

```bash
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_todo
DB_USERNAME=postgres
DB_PASSWORD=sua_senha_aqui
```

### Instalar dependências e migrar
```bash
composer install
php artisan migrate
```

### Iniciar servidor
```bash
php artisan serve
```
### Acessar aplicação no navegador
Abra: http://localhost:8000

### Configuração do Banco de Dados
no projeto foi utilizado o PostgreSQL,
para abrir em postgres: Crie o banco de dados com o nome do projeto
```bash
CREATE DATABASE laravel_todo;
```
### 👨‍💻Autor
Paulo Ricardo Fonseca - GitHub - Desenvolvedor Full Stack

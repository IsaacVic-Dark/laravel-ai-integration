# Laravel AI Model Integration

## 1. Project Overview

This project demonstrates the integration of AI-powered conversational capabilities into a Laravel application using **Laravel Converse** and the **Laravel AI SDK**.

The integration provides the foundation for building an AI chat assistant that can communicate with an AI model through an external AI provider.

The project is designed to support alternative AI providers, including Groq (which offers a free tier), rather than relying exclusively on OpenAI.

## 2. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.4+ | Backend programming language |
| Laravel 13 | Backend application framework |
| Laravel Converse | Conversational AI integration |
| Laravel AI SDK | AI provider and model communication |
| Groq | Alternative AI model provider |
| MySQL | Database management |
| React + TypeScript | Frontend interface |
| Inertia.js | Backend/frontend integration |
| Vite | Frontend development and asset bundling |

## 3. Project Requirements

Before running the project, ensure you have:

- PHP 8.4 or later
- Composer
- Node.js and npm
- MySQL
- A Groq API key (if using Groq)

## 4. Installation

### Clone or navigate to the project

```bash
cd AI_Test
```

### Install PHP dependencies

```bash
composer install
```

### Install frontend dependencies

```bash
npm install
```

### Configure environment variables

Create or update your `.env` file:

```env
APP_NAME="Laravel AI Integration"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aitest
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
```

Update the database credentials according to your local MySQL configuration.

## 5. Database Configuration

Create a MySQL database named:

```sql
CREATE DATABASE aitest;
```

Run the migrations:

```bash
php artisan migrate
```

Laravel Converse and the AI SDK use database tables to support conversational functionality.

The integration includes migrations for:

- `agent_conversations`
- `agent_conversation_messages`
- Additional Converse-related tables
- Converse web functionality

## 6. AI Provider Configuration

The application uses Laravel's AI SDK to communicate with external AI providers.

**Note:** The default ai model is openai, if you choose another model change config/ai.php

### Groq API configuration

Groq can be used as an alternative to OpenAI.

1. Create an account at [Groq Console](https://console.groq.com/).
2. Generate an API key.
3. Add the key to your `.env` file:

```env
GROQ_API_KEY=your_groq_api_key
```

4. Ensure the Laravel AI SDK is installed:

```bash
composer show laravel/ai
```

5. Ensure the SDK's AI configuration is available and configured to use the Groq provider.

**Important:** The project must have the appropriate provider configuration in `config/ai.php`. The exact configuration depends on the installed Laravel AI SDK version.

Never commit API keys or other sensitive credentials to Git.

## 7. Chat Interface

The project uses React and TypeScript for its frontend.

The custom chat page is located at:

```text
resources/
└── js/
    └── pages/
        └── chat.tsx
```

The page can be rendered using an Inertia route.

Example route in `routes/web.php`:

```php
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::get('/chat', function () {
    return Inertia::render('chat');
})->name('chat');
```

Once registered, the chat interface can be accessed at:

```text
http://localhost:8000/chat
```

The chat page and Converse's own web interface are separate routing concerns. Their URLs depend on the routes configured in the application and package.

## 8. Running the Application

Start the Laravel backend:

```bash
php artisan serve
```

Start the frontend development server:

```bash
npm run dev
```

Access the application:

```text
http://localhost:8000
```

Access the custom chat page, if its route is registered:

```text
http://localhost:8000/chat
```

## 9. Useful Artisan Commands

### Installing Laravel AI SDK

Install the Laravel AI SDK:

```bash
composer require laravel/ai
```

Publish the AI SDK configuration and migration files:

```bash
php artisan vendor:publish --provider="Laravel\Ai\AiServiceProvider"
```

Run database migrations:

```bash
php artisan migrate
```

### Installing Laravel Converse

Install Laravel Converse:

```bash
composer require laravel/converse
```

Run the Converse installation command:

```bash
php artisan converse:install
```

This publishes the Converse configuration, bot routes, required migrations, and generates the default Assistant agent.

### Useful AI and Converse Commands

| Command | Description |
|---|---|
| `php artisan converse:chat assistant` | Start an interactive terminal chat with the Assistant |
| `php artisan converse:list` | List registered Converse bots |
| `php artisan make:bot SupportAgent --agent` | Generate a new AI-powered bot |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:status` | Check migration status |
| `php artisan config:clear` | Clear cached configuration |
| `php artisan route:list --path=converse` | Display Converse-related routes |
| `php artisan serve` | Start the Laravel development server |
| `npm run dev` | Start the Vite frontend development server |

### Other Useful Commands

| Command | Description |
|---|---|
| `composer install` | Install PHP dependencies |
| `npm install` | Install frontend dependencies |
| `php artisan cache:clear` | Clear application cache |
| `php artisan migrate:rollback` | Roll back the latest migration batch |
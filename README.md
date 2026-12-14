# Laravel AI Integration & MCP Implementation

## 1. Project Overview

This project demonstrates the integration of AI-powered capabilities into a Laravel application using:

- **Laravel AI SDK** – Connects Laravel applications to external AI providers and models.
- **Laravel Converse** – Provides conversational AI functionality and conversation management.
- **Laravel MCP** – Exposes Laravel application functionality to external AI clients through the Model Context Protocol.
- **Laravel Boost** – Provides Laravel development tools and project context to AI coding assistants.

The project includes an employee management example that demonstrates how an external AI application can retrieve information from a Laravel database using MCP tools.

The objective is to understand how AI models, Laravel applications, MCP servers, and external AI clients communicate.

---

# 2. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.4+ | Backend programming language |
| Laravel 13 | Backend application framework |
| Laravel AI SDK | AI provider and model integration |
| Laravel Converse | Conversational AI integration |
| Laravel MCP | Exposes Laravel functionality to AI clients |
| Laravel Boost | Laravel development assistant integration |
| Groq | Alternative AI model provider |
| MySQL | Database management |
| React + TypeScript | Frontend interface |
| Inertia.js | Backend/frontend integration |
| Vite | Frontend development and asset bundling |
| GitHub Copilot | External AI client for testing MCP |

---

# 3. Project Requirements

Before running the project, ensure you have:

- PHP 8.4 or later
- Composer
- Node.js and npm
- MySQL
- A Groq API key (if using Groq)
- Visual Studio Code
- GitHub account
- GitHub Copilot extension

For the MCP implementation, VS Code with GitHub Copilot can be used as an external AI client.

---

# 4. Installation

## Clone or navigate to the project

```bash
cd AI_Test
```

## Install PHP dependencies

```bash
composer install
```

## Install frontend dependencies

```bash
npm install
```

## Configure environment variables

Create or update your `.env` file:

```env
APP_NAME="Laravel AI Integration"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aitest
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
```

Update the database credentials according to your local MySQL configuration.

---

# 5. Database Configuration

Create a MySQL database named:

```sql
CREATE DATABASE aitest;
```

Run the migrations:

```bash
php artisan migrate
```

The project includes migrations for:

- `users`
- `employees`
- `agent_conversations`
- Additional Laravel Converse-related tables

## Employee Database Structure

The employees table contains the following information:

| Column | Description |
|---|---|
| id | Employee primary key |
| employee_number | Unique employee number |
| first_name | Employee first name |
| last_name | Employee last name |
| email | Employee email address |
| phone | Employee phone number |
| gender | Employee gender |
| department | Employee department |
| position | Employee job position |
| date_of_birth | Employee date of birth |
| hire_date | Employee hiring date |
| basic_salary | Employee basic salary |
| employment_status | Active, inactive or terminated |

The employee migration is located at:

```text
database/migrations/2026_12_05_195339_create_employees_table.php
```

## Seed Employee Records

The project contains an `EmployeeSeeder` that creates 17 sample employees.

Run:

```bash
php artisan db:seed
```

Alternatively, run only the employee seeder:

```bash
php artisan db:seed --class=EmployeeSeeder
```

The seeder generates sample employee information using Faker.

**Note:** Running the seeder repeatedly may create duplicate employee numbers because the employee number is unique. Use an appropriate database reset or update the seeder if you want to run it repeatedly.

---

# 6. AI Provider Configuration

The application uses Laravel AI SDK to communicate with external AI providers.

The default AI model is OpenAI. If you choose another provider, update the configuration in:

```text
config/ai.php
```

## Groq API Configuration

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

5. Ensure the provider is configured correctly in `config/ai.php`.

**Important:** The exact provider configuration depends on the installed Laravel AI SDK version.

Never commit API keys or other sensitive credentials to Git.

---

# 7. Laravel Converse

Laravel Converse provides conversational AI functionality within the Laravel application.

It helps manage conversations and their associated messages, allowing users to interact with AI through a conversational interface.

Unlike a basic AI request, which may be independent of previous requests, a conversational implementation can maintain conversation history.

## Installation

Install Laravel Converse:

```bash
composer require laravel/converse
```

Run the installation command:

```bash
php artisan converse:install
```

This publishes the Converse configuration, bot routes, required migrations, and generates the default Assistant agent.

Run migrations:

```bash
php artisan migrate
```

## Chat Interface

The custom chat page is located at:

```text
resources/js/pages/chat.tsx
```

The application uses React and TypeScript for its frontend.

The chat route is registered in:

```text
routes/web.php
```

Example:

```php
Route::get('chat', function (Request $request) {
    return Inertia::render('chat', [
        'chat' => Converse::chat(
            'assistant',
            new: $request->session()->has('new_conversation')
        ),
    ]);
})->middleware(['auth', 'verified'])->name('chat');
```

The chat interface is accessible at:

```text
http://127.0.0.1:8000/chat
```

The route requires authentication and verification.

---

# 8. Model Context Protocol (MCP)

## What is MCP?

MCP stands for **Model Context Protocol**.

It is an open protocol that standardizes how AI applications communicate with external systems, services, and tools.

MCP allows an AI client to access functionality exposed by an MCP server without requiring the AI application to understand the internal implementation of that functionality.

For example, this project exposes an employee-counting tool through Laravel MCP.

An external AI application can request the number of employees registered in the Laravel database.

Laravel handles the database query and returns the result to the AI client.

## Why use MCP?

Without MCP, an AI application would need a custom integration for every external application it communicates with.

MCP provides a standardized communication approach.

For example:

- A Laravel application can expose employee information.
- An AI client can discover available employee tools.
- The AI client can execute those tools.
- Laravel processes the request and returns the result.

The AI client does not need direct database credentials or direct database access.

## MCP Architecture

The main MCP components are:

| Component | Responsibility |
|---|---|
| MCP Host | The AI application hosting the MCP experience |
| MCP Client | Establishes communication with MCP servers |
| MCP Server | Exposes tools, resources and prompts |
| MCP Tool | Performs an operation requested by an AI client |
| MCP Resource | Exposes readable information and context |
| MCP Prompt | Provides reusable prompt templates |

In this project:

- GitHub Copilot is the AI application and MCP host.
- VS Code manages the MCP client connection.
- Laravel acts as the MCP server.
- `GetEmployeeCount` is the MCP tool.
- MySQL stores the employee records.

## MCP Primitives

MCP provides three main server primitives.

### 1. Tools

Tools allow AI clients to execute operations.

Examples:

- Retrieve employee count.
- Find an employee.
- Calculate salary.
- Generate payroll summaries.
- Create employee records.

Our project implements a tool called `GetEmployeeCount`.

### 2. Resources

Resources expose information that an AI client can read.

Examples:

- Employee information.
- Organization details.
- Department information.
- Company policies.

### 3. Prompts

Prompts provide reusable instructions or templates that can be exposed to AI clients.

For example, an HR assistant could provide a reusable prompt for generating employee performance summaries.

**Note:** This project currently implements a tool. Its resources and prompts arrays are empty.

---

# 9. Laravel MCP Implementation

This section explains how MCP was implemented in the project.

The implementation uses three important parts:

1. MCP Tool
2. MCP Server
3. MCP Route

## Step 1: Create the MCP Tool

The tool is responsible for performing the actual operation.

Our example retrieves the total number of employees registered in the database.

File location:

```text
app/Mcp/Tools/GetEmployeeCount.php
```

Implementation:

```php
<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Returns the total number of employees registered in the organization.')]
class GetEmployeeCount extends Tool
{
    public function handle(Request $request): Response
    {
        $count = DB::table('employees')->count();

        return Response::text(
            "There are {$count} employees registered."
        );
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
```

### Understanding the implementation

**Extending Tool**

```php
class GetEmployeeCount extends Tool
```

The class extends Laravel's MCP Tool class.

This allows Laravel to recognize the class as an MCP tool and use the framework's tool functionality.

**Description attribute**

```php
#[Description('Returns the total number of employees registered in the organization.')]
```

This describes what the tool does.

The AI client can use the description to understand when the tool is relevant.

**Handle method**

```php
public function handle(Request $request): Response
```

This method executes when the tool is invoked.

**Database query**

```php
$count = DB::table('employees')->count();
```

This queries the employees table and returns the total number of records.

**Returning a response**

```php
return Response::text(
    "There are {$count} employees registered."
);
```

The result is returned to the MCP client as text.

**Schema method**

```php
public function schema(JsonSchema $schema): array
{
    return [];
}
```

This defines the tool's input schema.

The tool does not require any input parameters, so an empty array is returned.

---

## Step 2: Create the MCP Server

The MCP server registers the tools that should be available to external AI clients.

File location:

```text
app/Mcp/Servers/EmployeeServer.php
```

Implementation:

```php
<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use App\Mcp\Tools\GetEmployeeCount;

#[Name('Employee Server')]
#[Version('0.0.1')]
#[Instructions('Instructions describing how to use the server and its features.')]
class EmployeeServer extends Server
{
    protected array $tools = [
        GetEmployeeCount::class,
    ];

    protected array $resources = [
        //
    ];

    protected array $prompts = [
        //
    ];
}
```

### Understanding the implementation

**Extending Server**

```php
class EmployeeServer extends Server
```

This makes the class an MCP server using Laravel MCP.

**Server name**

```php
#[Name('Employee Server')]
```

Defines the server's name.

**Server version**

```php
#[Version('0.0.1')]
```

Defines the server version.

**Server instructions**

```php
#[Instructions('Instructions describing how to use the server and its features.')]
```

Provides instructions describing the server.

**Registering tools**

```php
protected array $tools = [
    GetEmployeeCount::class,
];
```

This registers `GetEmployeeCount` as an available tool.

The MCP server can expose multiple tools.

For example:

```php
protected array $tools = [
    GetEmployeeCount::class,
    GetEmployeeDetails::class,
    ListEmployees::class,
];
```

Each tool should be implemented in its own class.

This makes the application easier to maintain and extend.

---

## Step 3: Register the MCP Server Route

Laravel needs an endpoint through which external MCP clients can communicate with the server.

The route is registered in:

```text
routes/ai.php
```

Implementation:

```php
<?php

use App\Mcp\Servers\EmployeeServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp/employees', EmployeeServer::class);
```

### Understanding the implementation

`Mcp::web()` registers the MCP server as a web-accessible endpoint.

The first argument defines the endpoint:

```php
'/mcp/employees'
```

The second argument identifies the MCP server:

```php
EmployeeServer::class
```

Our endpoint is:

```text
http://127.0.0.1:8000/mcp/employees
```

The endpoint uses HTTP transport, specifically Streamable HTTP for MCP communication.

---

# 10. Testing Laravel MCP with MCP Inspector

Before connecting Laravel MCP to an actual AI application, it is useful to test the server independently.

Laravel provides an Artisan command for launching MCP Inspector.

## Step 1: Start Laravel

Open a terminal in your project directory:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Keep the server running.

Expected output:

```text
INFO Server running on [http://127.0.0.1:8000].
```

## Step 2: Verify the MCP route

Open another terminal and run:

```bash
php artisan route:list | findstr employees
```

Expected output should include:

```text
GET|HEAD  mcp/employees
DELETE    mcp/employees
POST      mcp/employees
```

The exact route output depends on the installed Laravel MCP version.

## Step 3: Launch MCP Inspector

Run:

```bash
php artisan mcp:inspector mcp/employees
```

Laravel launches the MCP Inspector and opens it in your browser.

The terminal displays information similar to:

```text
Starting the MCP Inspector...

MCP Inspector is up and running at:
http://localhost:6274/
```

## Step 4: Configure the Inspector

The MCP Inspector may initially display STDIO as the transport type.

Since our Laravel server uses Streamable HTTP, change the transport type to:

```text
Streamable HTTP
```

Configure the server URL:

```text
http://127.0.0.1:8000/mcp/employees
```

Click **Connect**.

## Step 5: Discover and execute tools

Once connected:

1. Navigate to the Tools section.
2. Find `get-employee-count` (the displayed name may depend on Laravel MCP's tool-name generation).
3. Select the tool.
4. Execute it.

Expected response:

```text
There are 17 employees registered.
```

The number is illustrative based on the sample seeder. The actual result depends on the records in the database.

**Important:** The Inspector is a testing interface. It does not automatically create or register tools. Tools must be registered in the MCP server class.

---

# 11. Connecting Laravel MCP to GitHub Copilot Free

After testing the Laravel MCP server using Inspector, the next step is to connect it to an actual AI application.

For this implementation, we use Visual Studio Code and GitHub Copilot.

This allows us to ask questions in natural language and have Copilot invoke tools exposed by our Laravel application.

## Why GitHub Copilot?

- It integrates directly into Visual Studio Code.
- It supports MCP servers.
- It provides an Agent mode for tool execution.
- It has a Free plan with usage limits.
- It allows local MCP server integration without deploying Laravel to a public server.

Availability and usage limits depend on GitHub's current Copilot offering.

## Step 1: Install GitHub Copilot

Open Visual Studio Code.

Press:

```text
Ctrl + Shift + X
```

Search for and install:

- GitHub Copilot
- GitHub Copilot Chat, if separately listed in your VS Code version.

Sign in using your GitHub account and activate Copilot Free if available.

## Step 2: Configure the MCP server in VS Code

VS Code supports MCP server configuration through:

```text
.vscode/mcp.json
```

In our project, the file already contains Laravel Boost.

Location:

```text
C:\laragon\www\AI_Test\.vscode\mcp.json
```

Our final configuration registers two MCP servers:

```json
{
    "servers": {
        "laravel-boost": {
            "command": "php",
            "args": [
                "artisan",
                "boost:mcp"
            ]
        },
        "laravel-employees": {
            "type": "http",
            "url": "http://127.0.0.1:8000/mcp/employees"
        }
    }
}
```

### Understanding the configuration

**Laravel Boost**

```json
"laravel-boost": {
    "command": "php",
    "args": [
        "artisan",
        "boost:mcp"
    ]
}
```

This registers Laravel Boost as an MCP server.

It provides Laravel development-related capabilities to supported AI coding clients.

It uses STDIO communication.

**Laravel Employees**

```json
"laravel-employees": {
    "type": "http",
    "url": "http://127.0.0.1:8000/mcp/employees"
}
```

This registers our custom Laravel MCP server.

It uses HTTP transport and connects directly to the Laravel endpoint.

### Why register two servers?

An AI application can connect to multiple MCP servers.

In our case:

| MCP Server | Responsibility |
|---|---|
| laravel-boost | Laravel development assistance |
| laravel-employees | Employee information from our application database |

Both servers can be available to the same supported AI client.

## Step 3: Start the Laravel application

Open a terminal in the AI_Test project.

Run:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Keep the terminal running.

The Laravel endpoint must be accessible before VS Code can connect to it.

## Step 4: Initialize GitHub Copilot Chat

Open Copilot Chat in VS Code.

Select Agent mode.

Start a conversation and send a simple message, for example:

```text
Hello Copilot. I am learning how to use MCP servers in VS Code.
```

Wait for Copilot to respond.

This step is important because, in our setup, attempting to start the MCP server before initializing the Copilot session produced a session-runtime error.

## Step 5: Start the MCP server

Open the Command Palette:

```text
Ctrl + Shift + P
```

Search for:

```text
MCP: List Servers
```

Find:

```text
laravel-employees
```

Start the server.

Once connected, inspect the available tools through Copilot's tool configuration interface.

You should find the employee-counting tool registered by `EmployeeServer`.

## Step 6: Execute the MCP tool through Copilot

Open Copilot Chat.

Make sure Agent mode is selected.

Send this request:

```text
Using my laravel-employees MCP server,
retrieve the total number of employees
registered in my database.
```

Copilot should identify the relevant MCP tool and request its execution.

Approve the tool invocation if prompted.

Laravel executes:

```php
$count = DB::table('employees')->count();
```

It returns the result:

```text
There are 17 employees registered.
```

Copilot then uses the returned result to formulate a natural-language response.

The number will depend on the actual database records.

---

# 12. Understanding the MCP Communication Flow

It is important to understand what happens when you ask Copilot a question.

Consider this request:

```text
How many employees are registered in my organization?
```

The process works as follows:

### 1. User submits a question

The user sends a natural-language request through GitHub Copilot Chat.

### 2. AI interprets the request

Copilot understands that the user needs information about employee records.

### 3. Tool discovery and selection

Copilot identifies an available tool that can retrieve the employee count.

In our project, that tool is:

```text
GetEmployeeCount
```

### 4. MCP client sends a request

VS Code's MCP client communicates with the Laravel MCP server through:

```text
http://127.0.0.1:8000/mcp/employees
```

### 5. Laravel executes the tool

Laravel invokes the tool's handle method:

```php
public function handle(Request $request): Response
{
    $count = DB::table('employees')->count();

    return Response::text(
        "There are {$count} employees registered."
    );
}
```

### 6. Laravel returns the result

The MCP server sends the tool result back to the MCP client.

### 7. AI generates the final response

Copilot uses the returned information to formulate its response.

The complete flow:

```text
User
 |
 v
GitHub Copilot
 |
 v
MCP Client
 |
 v
Laravel MCP Server
 |
 v
GetEmployeeCount Tool
 |
 v
Employees Database
 |
 v
Tool Result
 |
 v
MCP Client
 |
 v
GitHub Copilot
 |
 v
Final Response to User
```

**Important concept:**

The AI does not directly query the Laravel database.

Instead, it invokes tools exposed by the Laravel MCP server. Laravel performs the database operations and returns the results.

The AI model is responsible for understanding the user's request and deciding which available tool is appropriate.

Laravel is responsible for executing the actual business operation.

---

# 13. Common Errors Encountered and Their Solutions

During this implementation, we encountered several errors. Understanding them will help when troubleshooting future MCP integrations.

## Error 1: MCP Inspector displays no tools

### Problem

After running:

```bash
php artisan mcp:inspector mcp/employees
```

The MCP Inspector opened, but no tools were visible.

### Cause

The Inspector was initially configured to use STDIO transport.

However, our Laravel MCP server was registered using:

```php
Mcp::web('/mcp/employees', EmployeeServer::class);
```

This means the server uses Streamable HTTP.

### Solution

In MCP Inspector:

1. Open the Transport Type dropdown.
2. Select Streamable HTTP.
3. Enter the endpoint:

```text
http://127.0.0.1:8000/mcp/employees
```

4. Click Connect.
5. Open the Tools section.

Also verify that the tool is registered in `EmployeeServer.php`.

---

## Error 2: ECONNREFUSED ::1:8000

### Error

```text
Connection failed:

McpError: MCP error -32099:
request to http://localhost:8000/mcp/employees failed,
reason: connect ECONNREFUSED ::1:8000
```

### Cause

The hostname `localhost` resolved to the IPv6 loopback address:

```text
::1
```

However, the Laravel development server was listening on IPv4.

The Inspector attempted to connect to the IPv6 address, where no server was listening.

### Solution

Replace:

```text
http://localhost:8000/mcp/employees
```

With:

```text
http://127.0.0.1:8000/mcp/employees
```

Start Laravel using:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Use the same IPv4 address in the VS Code MCP configuration.

---

## Error 3: HTTP 405 Method Not Allowed

### Error

When testing the endpoint using:

```bash
curl -i http://127.0.0.1:8000/mcp/employees
```

The response was:

```text
HTTP/1.1 405 Method Not Allowed

Allow: POST
```

### Cause

By default, curl sends a GET request.

Our MCP endpoint expects POST requests for MCP operations.

The endpoint was reachable, but the HTTP method used in the test was not allowed.

### Solution

Do not change the Laravel MCP route to GET.

The 405 response confirms that Laravel received the request and that the endpoint is responding.

Use MCP Inspector or an MCP-compatible client to perform the actual MCP initialization and tool execution.

---

## Error 4: Test-NetConnection is not recognized

### Error

```text
'Test-NetConnection' is not recognized as an internal
or external command
```

### Cause

The command:

```powershell
Test-NetConnection 127.0.0.1 -Port 8000
```

is a PowerShell command.

The terminal being used was Git Bash.

### Solution

Either open PowerShell and execute:

```powershell
Test-NetConnection 127.0.0.1 -Port 8000
```

Or use curl in Git Bash:

```bash
curl -i http://127.0.0.1:8000/mcp/employees
```

---

## Error 5: Cannot start an MCP server before the session runtime has been created

### Error

When attempting to start `laravel-employees` in VS Code, the following error appeared:

```text
Server 'laravel-employees' failed:

Cannot start an MCP server before the session runtime
has been created. Send a message first.
```

### Cause

VS Code was attempting to start the MCP server before the Copilot Agent session runtime had been initialized.

This was a VS Code/Copilot session lifecycle issue, not a Laravel endpoint error.

### Solution

Initialize the Copilot session before attempting to start the server.

1. Open GitHub Copilot Chat.
2. Select Agent mode.
3. Start a new conversation.
4. Send a simple message:

```text
Hello Copilot. I am learning how to use MCP servers.
```

5. Wait for Copilot to respond.
6. Open the Command Palette.
7. Run:

```text
MCP: List Servers
```

8. Select `laravel-employees`.
9. Start the server again.

The important lesson is to initialize the Copilot session before starting the MCP server when this particular runtime error occurs.

---

# 14. Useful Artisan Commands

## Laravel MCP

| Command | Description |
|---|---|
| `php artisan mcp:inspector mcp/employees` | Launch MCP Inspector for the employee server |
| `php artisan route:list \| findstr employees` | Check employee MCP routes |
| `php artisan serve --host=127.0.0.1 --port=8000` | Start Laravel on IPv4 localhost |
| `php artisan config:clear` | Clear configuration cache |
| `php artisan route:clear` | Clear route cache |
| `php artisan optimize:clear` | Clear Laravel optimization caches |

## Laravel AI SDK and Converse

### Install Laravel AI SDK

```bash
composer require laravel/ai
```

Publish its configuration and migration files:

```bash
php artisan vendor:publish --provider="Laravel\Ai\AiServiceProvider"
```

### Install Laravel Converse

```bash
composer require laravel/converse
```

Run the installation command:

```bash
php artisan converse:install
```

### Other useful commands

| Command | Description |
|---|---|
| `php artisan converse:chat assistant` | Start an interactive terminal chat |
| `php artisan converse:list` | List registered Converse bots |
| `php artisan make:bot SupportAgent --agent` | Generate a new AI-powered bot |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:status` | Check migration status |
| `php artisan route:list --path=converse` | Display Converse-related routes |
| `php artisan serve` | Start Laravel development server |
| `npm run dev` | Start Vite development server |

---

# 15. Project Structure

The important files involved in the AI and MCP implementation are:

```text
AI_Test/
│
├── app/
│   ├── Ai/
│   │   ├── Agents/
│   │   │   └── Assistant.php
│   │   └── Tools/
│   │
│   ├── Mcp/
│   │   ├── Servers/
│   │   │   └── EmployeeServer.php
│   │   │
│   │   └── Tools/
│   │       └── GetEmployeeCount.php
│   │
│   └── Models/
│       └── Employee.php
│
├── database/
│   ├── migrations/
│   │   └── 2026_12_05_195339_create_employees_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── EmployeeSeeder.php
│
├── routes/
│   ├── ai.php
│   └── web.php
│
├── resources/
│   └── js/
│       └── pages/
│           └── chat.tsx
│
├── .vscode/
│   └── mcp.json
│
└── README.md
```

---

# 16. Security Considerations

MCP tools can expose sensitive application functionality to external AI clients.

When implementing MCP in real-world applications, consider the following:

1. **Authentication:** Protect MCP endpoints and ensure only authorized clients can connect.
2. **Authorization:** Verify whether the authenticated user has permission to execute a particular tool.
3. **Sensitive information:** Avoid exposing passwords, employee personal information, salary information or other confidential data unnecessarily.
4. **Multi-tenancy:** Ensure that users can only access records belonging to their organization.
5. **Input validation:** Validate all tool inputs before executing operations.
6. **Destructive operations:** Require appropriate authorization and confirmation before executing sensitive actions.
7. **Audit logging:** Record important tool executions for accountability.

For this learning implementation, use dummy employee records rather than production employee information.

---

# 17. Future Improvements

The current MCP implementation only exposes the employee count.

The server can be extended with additional tools.

Potential tools include:

| Tool | Responsibility |
|---|---|
| GetEmployeeCount | Retrieve the total number of employees |
| ListEmployees | Retrieve employee records |
| GetEmployeeDetails | Retrieve a specific employee |
| GetDepartmentEmployees | Retrieve employees by department |
| CalculateSalary | Calculate employee salary |
| GetPayrollSummary | Retrieve payroll summaries |
| GetEmployeeByNumber | Find an employee using their employee number |

Additional resources and prompts can also be registered in the MCP server.

The long-term goal is to build an AI-powered HR assistant that can retrieve employee information and interact with different parts of the HR application through Laravel MCP.

---

# 18. Useful Documentation

- [Laravel AI SDK](https://laravel.com/docs/12.x/ai)
- [Laravel MCP Documentation](https://laravel.com/docs/12.x/mcp)
- [Laravel Boost](https://laravel.com/docs/12.x/boost)
- [Model Context Protocol Documentation](https://modelcontextprotocol.io/docs/getting-started/intro)
- [Visual Studio Code MCP Documentation](https://code.visualstudio.com/docs/copilot/customization/mcp-servers)
- [GitHub Copilot Documentation](https://docs.github.com/en/copilot)
- [Groq Console](https://console.groq.com/)

**Note:** Documentation links and framework versions should be checked against the versions installed in the project.

---

# 19. Conclusion

This project demonstrates how Laravel can integrate with AI models and expose application functionality to external AI clients through MCP.

The key concepts demonstrated are:

- Laravel AI SDK connects Laravel to external AI providers.
- Laravel Converse provides conversational AI functionality.
- Laravel MCP exposes application functionality through standardized tools.
- Laravel Boost provides development-oriented AI capabilities.
- GitHub Copilot acts as an external AI client capable of discovering and invoking MCP tools.

The most important architectural lesson is that the AI model does not need direct access to the application's database.

Instead, the Laravel MCP server exposes controlled functionality through tools. The AI client discovers those tools, invokes them when appropriate, and uses their returned results to generate responses.

This separation makes it possible to build AI-powered applications while keeping business logic and database operations inside Laravel.
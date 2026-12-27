
# Inventory MCP Server

A Laravel-based Model Context Protocol (MCP) server that enables AI clients to access product information, monitor stock levels, and analyze inventory data.

## Features

- Product lookup by SKU.
- Product listing with pagination.
- Low-stock product detection.
- Inventory policy resource.
- Inventory analysis prompt.
- Read-only MCP tools.
- Input validation and structured responses.
- Local STDIO and HTTP transport support.
- Layered application architecture.

## Tech Stack

- PHP
- Laravel 13
- Laravel MCP
- Eloquent ORM
- Model Context Protocol (MCP)
- MCP Inspector
- Automated Feature Testing

## MCP Capabilities

### Tools

| Tool Class | Description |
|---|---|
| `GetProductBySkuTool` | Retrieves product information using its SKU. |
| `GetProductsTool` | Retrieves a paginated list of products. |
| `GetLowStockProductsTool` | Identifies products with low inventory levels. |

### Resources

| Resource Class | Description |
|---|---|
| `InventoryPolicyResource` | Provides inventory management policies to AI clients. |

### Prompts

| Prompt Class | Description |
|---|---|
| `AnalyzeInventoryPrompt` | Provides a reusable prompt for inventory analysis. |

## Architecture

The project uses a layered architecture to separate MCP interactions from business logic and database operations.

```text
AI Client / MCP Inspector
          |
     MCP Server
          |
       MCP Tools
          |
     Service Layer
          |
   Repository Layer
          |
       Database
```

Data Transfer Objects (DTOs) are used to transfer structured data between application layers.

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd <project-directory>
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure the database connection in your local `.env` file.

### 4. Run database migrations

```bash
php artisan migrate
```

## MCP Server Configuration

The server supports two communication transports:

| Transport | Configuration |
|---|---|
| STDIO | `inventory` |
| HTTP | `/mcp/inventory` |

The MCP server is registered only in the local and testing environments.

## Testing with MCP Inspector

### STDIO Transport

```bash
php artisan mcp:inspector inventory
```

### HTTP Transport

Start the Laravel application:

```bash
php artisan serve
```

Then launch the Inspector in another terminal:

```bash
php artisan mcp:inspector mcp/inventory
```

Connect to the server to discover and test its tools, resources, and prompts.

## Example Use Cases

AI clients can use the server to answer questions such as:

- Find a product using its SKU.
- Show available products.
- Which products have low stock?
- What are the inventory management policies?
- Analyze the current inventory status.

## MCP Inspector Demo

![MCP Inspector](docs/screenshots/mcp-inspector.png)

## Automated Testing

Run the existing test suite:

```bash
php artisan test
```

## Security

The MCP tools are designed for read-only inventory operations.

The server is intended for local development and testing. Authentication, authorization, and additional security controls are required before exposing the HTTP endpoint in production.

## Project Purpose

This personal project demonstrates practical experience with MCP integration, Laravel application architecture, AI tool integration, and structured access to business data.

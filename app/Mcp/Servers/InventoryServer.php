<?php



namespace App\Mcp\Servers;

use App\Mcp\Tools\GetProductBySkuTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use Laravel\Mcp\Server\Attributes\Instructions;
use App\Mcp\Tools\GetProductsTool;
use App\Mcp\Tools\GetLowStockProductsTool;
use App\Mcp\Resources\InventoryPolicyResource;
use App\Mcp\Prompts\AnalyzeInventoryPrompt;
#[Name('Inventory Server')]
#[Version('1.0.0')]
#[Instructions('Provides access to product information and inventory stock data.')]
class InventoryServer extends Server
{
    protected array $tools = [
        GetProductBySkuTool::class,
        GetProductsTool::class,
        GetLowStockProductsTool::class,
    ];
    protected array $resources = [
        InventoryPolicyResource::class,
    ];

    protected array $prompts = [
        AnalyzeInventoryPrompt::class,
    ];
}

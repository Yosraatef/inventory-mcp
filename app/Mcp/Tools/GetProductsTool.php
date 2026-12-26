<?php


namespace App\Mcp\Tools;

use App\Mcp\Support\ProductPageResponse;
use App\Services\InventoryService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Laravel\Mcp\ResponseFactory;
#[Name('get_products')]
#[Description('Returns a paginated list of inventory products with their available stock.')]
#[IsReadOnly]
class GetProductsTool extends Tool
{
    public function schema(JsonSchema $schema): array
    {
        return [
            'page' => $schema->integer()
                ->description('Page number, starting from 1.'),

            'per_page' => $schema->integer()
                ->description('Number of products per page, from 1 to 100.'),
        ];
    }

    public function handle(
        Request $request,
        InventoryService $service
    ): ResponseFactory {
        $validated = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $products = $service->getProducts(
            page: (int) ($validated['page'] ?? 1),
            perPage: (int) ($validated['per_page'] ?? 20)
        );

        return ProductPageResponse::fromPaginator($products);
    }
}

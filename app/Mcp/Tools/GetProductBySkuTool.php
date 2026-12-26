<?php



namespace App\Mcp\Tools;

use App\Services\InventoryService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Laravel\Mcp\ResponseFactory;
#[Name('get_product_by_sku')]
#[Description('Retrieves product details and available stock using its unique SKU.')]
#[IsReadOnly]
class GetProductBySkuTool extends Tool
{
    public function schema(JsonSchema $schema): array
    {
        return [
            'sku' => $schema->string()
                ->description('The unique stock keeping unit of the product.')
                ->required(),
        ];
    }

    public function handle(
        Request $request,
        InventoryService $inventoryService
    ): Response|ResponseFactory {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255'],
        ]);

        $product = $inventoryService->getProductBySku(
            $validated['sku']
        );

        if ($product === null) {
            return Response::error('Product not found.');
        }

        return Response::structured([
            'product' => $product->toArray(),
        ]);
    }
}

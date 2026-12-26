<?php

declare(strict_types=1);

namespace Tests\Feature\Mcp;

use App\Mcp\Servers\InventoryServer;
use App\Mcp\Tools\GetProductsTool;
use App\Mcp\Tools\GetProductBySkuTool;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryServerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_paginated_products(): void
    {
        Product::factory()->count(3)->create();

        $response = InventoryServer::tool(
            GetProductsTool::class,
            [
                'page' => 1,
                'per_page' => 2,
            ]
        );

        $response
            ->assertOk()
            ->assertStructuredContentCount(2, 'products')
            ->assertStructuredContentPath('pagination.total', 3);
    }

    public function test_it_handles_unknown_product_sku(): void
    {
        $response = InventoryServer::tool(
            GetProductBySkuTool::class,
            [
                'sku' => 'NOT-FOUND',
            ]
        );

        $response->assertHasErrors();
    }
}

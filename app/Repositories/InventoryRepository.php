<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryRepository
{
    public function getProducts(
        int $page,
        int $perPage
    ): LengthAwarePaginator {
        return $this->queryWithStock()
            ->orderBy('products.id')
            ->paginate(
                perPage: $perPage,
                page: $page
            );
    }

    public function findBySku(string $sku): ?Product
    {
        return $this->queryWithStock()
            ->where('products.sku', $sku)
            ->first();
    }

    public function getLowStockProducts(
        int $page,
        int $perPage
    ): LengthAwarePaginator {
        return $this->queryWithStock()
            ->where('products.is_active', true)
            ->whereRaw(
                'COALESCE(stock_totals.available_stock, 0)
                 <= products.reorder_level'
            )
            ->orderBy('products.id')
            ->paginate(
                perPage: $perPage,
                page: $page
            );
    }

    private function queryWithStock(): Builder
    {
        $stockTotals = StockMovement::query()
            ->select('product_id')
            ->selectRaw(
                'SUM(
                    CASE
                        WHEN type = ? THEN CAST(quantity AS SIGNED)
                        WHEN type = ? THEN -CAST(quantity AS SIGNED)
                        ELSE 0
                    END
                ) AS available_stock',
                [
                    StockMovementType::Incoming->value,
                    StockMovementType::Outgoing->value,
                ]
            )
            ->groupBy('product_id');

        return Product::query()
            ->leftJoinSub(
                $stockTotals,
                'stock_totals',
                function (JoinClause $join): void {
                    $join->on(
                        'products.id',
                        '=',
                        'stock_totals.product_id'
                    );
                }
            )
            ->select('products.*')
            ->selectRaw(
                'COALESCE(stock_totals.available_stock, 0)
                 AS available_stock'
            )
            ->with('category:id,name')
            ->withCasts([
                'available_stock' => 'integer',
            ]);
    }
}

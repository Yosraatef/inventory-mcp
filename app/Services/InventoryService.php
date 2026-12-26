<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ProductStockDTO;
use App\Models\Product;
use App\Repositories\InventoryRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryService
{
    private const MAX_PER_PAGE = 100;

    public function __construct(
        private readonly InventoryRepository $repository
    ) {
    }

    public function getProducts(
        int $page = 1,
        int $perPage = 20
    ): LengthAwarePaginator {
        return $this->repository
            ->getProducts(
                page: max($page, 1),
                perPage: $this->normalizePerPage($perPage)
            )
            ->through(
                fn (Product $product): ProductStockDTO =>
                $this->toDTO($product)
            );
    }

    public function getProductBySku(
        string $sku
    ): ?ProductStockDTO {
        $sku = trim($sku);

        if ($sku === '') {
            return null;
        }

        $product = $this->repository->findBySku($sku);

        return $product
            ? $this->toDTO($product)
            : null;
    }

    public function getLowStockProducts(
        int $page = 1,
        int $perPage = 20
    ): LengthAwarePaginator {
        return $this->repository
            ->getLowStockProducts(
                page: max($page, 1),
                perPage: $this->normalizePerPage($perPage)
            )
            ->through(
                fn (Product $product): ProductStockDTO =>
                $this->toDTO($product)
            );
    }

    private function normalizePerPage(int $perPage): int
    {
        return min(max($perPage, 1), self::MAX_PER_PAGE);
    }

    private function toDTO(Product $product): ProductStockDTO
    {
        return new ProductStockDTO(
            id: (int) $product->id,
            name: $product->name,
            sku: $product->sku,
            description: $product->description,
            category: $product->category?->name,
            availableStock: (int) $product->available_stock,
            reorderLevel: $product->reorder_level,
            isActive: $product->is_active,
        );
    }
}

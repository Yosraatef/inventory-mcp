<?php

declare(strict_types=1);

namespace App\DTOs;

use Illuminate\Contracts\Support\Arrayable;

final readonly class ProductStockDTO implements Arrayable
{
    public function __construct(
        public int $id,
        public string $name,
        public string $sku,
        public ?string $description,
        public ?string $category,
        public int $availableStock,
        public int $reorderLevel,
        public bool $isActive,
    ) {
    }

    public function isLowStock(): bool
    {
        return $this->isActive
            && $this->availableStock <= $this->reorderLevel;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'description' => $this->description,
            'category' => $this->category,
            'available_stock' => $this->availableStock,
            'reorder_level' => $this->reorderLevel,
            'is_active' => $this->isActive,
            'is_low_stock' => $this->isLowStock(),
        ];
    }
}

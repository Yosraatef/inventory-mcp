<?php

namespace Database\Seeders;

use App\Enums\StockMovementType;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $user = User::firstOrCreate(
            ['email' => 'inventory@example.test'],
            [
                'name' => 'Inventory Demo User',
                'password' => Hash::make(Str::random(32)),
            ]
        );

        $electronics = Category::firstOrCreate([
            'name' => 'Electronics',
        ]);

        $stationery = Category::firstOrCreate([
            'name' => 'Stationery',
        ]);

        $items = [
            [
                'name' => 'Laptop',
                'sku' => 'LAP-001',
                'category_id' => $electronics->id,
                'incoming' => 100,
                'outgoing' => 30,
            ],
            [
                'name' => 'HDMI Cable',
                'sku' => 'HDMI-001',
                'category_id' => $electronics->id,
                'incoming' => 20,
                'outgoing' => 16,
            ],
            [
                'name' => 'Notebook',
                'sku' => 'NOTE-001',
                'category_id' => $stationery->id,
                'incoming' => 10,
                'outgoing' => 10,
            ],
        ];

        foreach ($items as $item) {
            $product = Product::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'category_id' => $item['category_id'],
                    'reorder_level' => 10,
                    'is_active' => true,
                ]
            );

            if ($product->stockMovements()->exists()) {
                continue;
            }

            $product->stockMovements()->createMany([
                [
                    'created_by' => $user->id,
                    'type' => StockMovementType::Incoming,
                    'quantity' => $item['incoming'],
                    'note' => 'Opening stock',
                ],
                [
                    'created_by' => $user->id,
                    'type' => StockMovementType::Outgoing,
                    'quantity' => $item['outgoing'],
                    'note' => 'Demo sale',
                ],
            ]);
        }
    }
}

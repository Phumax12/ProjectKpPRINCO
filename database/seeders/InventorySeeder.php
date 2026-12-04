<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $adminId = $admin?->id;

        $items = [
            [
                'sku' => 'KRT-HVS-A4-70',
                'name' => 'Kertas HVS A4 70gr',
                'category' => 'kertas',
                'unit' => 'lembar',
                'current_stock' => 5000,
                'min_stock' => 500,
            ],
            [
                'sku' => 'KRT-HVS-A4-80',
                'name' => 'Kertas HVS A4 80gr',
                'category' => 'kertas',
                'unit' => 'lembar',
                'current_stock' => 3000,
                'min_stock' => 400,
            ],
            [
                'sku' => 'KRT-HVS-F4-70',
                'name' => 'Kertas HVS F4 70gr',
                'category' => 'kertas',
                'unit' => 'lembar',
                'current_stock' => 4000,
                'min_stock' => 500,
            ],
            [
                'sku' => 'ATK-MIKA-BENING',
                'name' => 'Plastik Mika Bening Jilid',
                'category' => 'atk',
                'unit' => 'lembar',
                'current_stock' => 400,
                'min_stock' => 50,
            ],
            [
                'sku' => 'ATK-LAKBAN-HITAM',
                'name' => 'Lakban Hitam Jilid 2 Inch',
                'category' => 'atk',
                'unit' => 'roll',
                'current_stock' => 25,
                'min_stock' => 5,
            ],
            [
                'sku' => 'ATK-SPIRAL-KAWAT',
                'name' => 'Spiral Kawat Jilid',
                'category' => 'atk',
                'unit' => 'buah',
                'current_stock' => 150,
                'min_stock' => 20,
            ],
            [
                'sku' => 'ATK-PLASTIK-LAMINASI',
                'name' => 'Plastik Film Laminasi Panas A4',
                'category' => 'atk',
                'unit' => 'lembar',
                'current_stock' => 300,
                'min_stock' => 50,
            ],
        ];

        foreach ($items as $data) {
            $item = InventoryItem::firstOrNew(['sku' => $data['sku']]);
            $isNew = !$item->exists;

            $item->fill([
                'name' => $data['name'],
                'category' => $data['category'],
                'unit' => $data['unit'],
                'current_stock' => $data['current_stock'],
                'min_stock' => $data['min_stock'],
                'is_active' => true,
            ]);
            $item->save();

            if ($isNew) {
                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $data['current_stock'],
                    'before_stock' => 0,
                    'after_stock' => $data['current_stock'],
                    'reason' => 'Stok awal sistem',
                    'user_id' => $adminId,
                ]);
            }
        }
    }
}


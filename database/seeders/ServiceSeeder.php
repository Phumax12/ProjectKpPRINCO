<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\ServiceMaterial;
use App\Models\ServiceOption;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Print Dokumen',
                'category' => 'print',
                'description' => 'Cetak dokumen digital format PDF, DOCX, dan gambar dengan hasil tajam dan presisi.',
                'unit' => 'lembar',
                'base_price' => 500.00,
                'options' => [
                    ['option_type' => 'paper_size', 'option_name' => 'A4', 'additional_price' => 0],
                    ['option_type' => 'paper_size', 'option_name' => 'F4 (Folio)', 'additional_price' => 200],
                    ['option_type' => 'paper_size', 'option_name' => 'A3', 'additional_price' => 1500],
                    ['option_type' => 'color_type', 'option_name' => 'Hitam Putih', 'additional_price' => 0],
                    ['option_type' => 'color_type', 'option_name' => 'Warna Standar', 'additional_price' => 500],
                    ['option_type' => 'color_type', 'option_name' => 'Full Color (Gambar Penuh)', 'additional_price' => 1500],
                    ['option_type' => 'paper_type', 'option_name' => 'HVS 70gr', 'additional_price' => 0],
                    ['option_type' => 'paper_type', 'option_name' => 'HVS 80gr', 'additional_price' => 150],
                    ['option_type' => 'side_type', 'option_name' => 'Satu Sisi (Simplex)', 'additional_price' => 0],
                    ['option_type' => 'side_type', 'option_name' => 'Bolak-balik (Duplex)', 'additional_price' => 200],
                ],
                'material_sku' => 'KRT-HVS-A4-70',
                'multiplier' => 1.0000,
            ],
            [
                'name' => 'Fotokopi',
                'category' => 'fotokopi',
                'description' => 'Fotokopi cepat dokumen, berkas, formulir, dan buku berkualitas tinggi.',
                'unit' => 'lembar',
                'base_price' => 300.00,
                'options' => [
                    ['option_type' => 'paper_size', 'option_name' => 'A4', 'additional_price' => 0],
                    ['option_type' => 'paper_size', 'option_name' => 'F4 (Folio)', 'additional_price' => 100],
                    ['option_type' => 'side_type', 'option_name' => 'Satu Sisi', 'additional_price' => 0],
                    ['option_type' => 'side_type', 'option_name' => 'Bolak-balik', 'additional_price' => 150],
                ],
                'material_sku' => 'KRT-HVS-A4-70',
                'multiplier' => 1.0000,
            ],
            [
                'name' => 'Scan Dokumen',
                'category' => 'scan',
                'description' => 'Digitalisasi berkas fisik menjadi file PDF atau JPG resolusi tinggi.',
                'unit' => 'dokumen',
                'base_price' => 1000.00,
                'options' => [
                    ['option_type' => 'resolution', 'option_name' => '200 DPI (Standar)', 'additional_price' => 0],
                    ['option_type' => 'resolution', 'option_name' => '300 DPI (Kualitas Tinggi)', 'additional_price' => 500],
                    ['option_type' => 'resolution', 'option_name' => '600 DPI (Presisi Arsip)', 'additional_price' => 1500],
                ],
                'material_sku' => null,
                'multiplier' => null,
            ],
            [
                'name' => 'Jilid Dokumen',
                'category' => 'jilid',
                'description' => 'Penjilidan rapi untuk laporan, skripsi, modul, dan presentasi kerja.',
                'unit' => 'buku',
                'base_price' => 5000.00,
                'options' => [
                    ['option_type' => 'finishing', 'option_name' => 'Jilid Lakban Mika Bening', 'additional_price' => 0],
                    ['option_type' => 'finishing', 'option_name' => 'Jilid Spiral Kawat', 'additional_price' => 7000],
                    ['option_type' => 'finishing', 'option_name' => 'Hard Cover Emas', 'additional_price' => 25000],
                ],
                'material_sku' => 'ATK-MIKA-BENING',
                'multiplier' => 2.0000,
            ],
            [
                'name' => 'Laminasi Panas',
                'category' => 'laminasi',
                'description' => 'Pelapisan plastik panas untuk melindungi dokumen penting dari air dan debu.',
                'unit' => 'lembar',
                'base_price' => 3000.00,
                'options' => [
                    ['option_type' => 'paper_size', 'option_name' => 'A4 / Folio', 'additional_price' => 0],
                    ['option_type' => 'paper_size', 'option_name' => 'A3', 'additional_price' => 3000],
                ],
                'material_sku' => 'ATK-PLASTIK-LAMINASI',
                'multiplier' => 1.0000,
            ],
        ];

        foreach ($services as $srvData) {
            $service = Service::updateOrCreate(
                ['name' => $srvData['name']],
                [
                    'category' => $srvData['category'],
                    'description' => $srvData['description'],
                    'unit' => $srvData['unit'],
                    'base_price' => $srvData['base_price'],
                    'is_active' => true,
                ]
            );

            foreach ($srvData['options'] as $opt) {
                ServiceOption::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'option_type' => $opt['option_type'],
                        'option_name' => $opt['option_name'],
                    ],
                    [
                        'additional_price' => $opt['additional_price'],
                        'is_active' => true,
                    ]
                );
            }

            if (!empty($srvData['material_sku'])) {
                $material = InventoryItem::where('sku', $srvData['material_sku'])->first();
                if ($material) {
                    ServiceMaterial::updateOrCreate(
                        [
                            'service_id' => $service->id,
                            'inventory_item_id' => $material->id,
                        ],
                        [
                            'multiplier' => $srvData['multiplier'],
                        ]
                    );
                }
            }
        }
    }
}


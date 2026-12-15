<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\MobileModel;
use App\Models\ModelVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FakeCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Apple' => [
                'logo' => '/images/models/phone.svg',
                'models' => [
                    ['name' => 'iPhone 15 Pro', 'slug' => 'iphone-15-pro', 'image' => '/images/models/phone.svg', 'variants' => [['8 GB', '128 GB', 62000, 72000], ['8 GB', '256 GB', 72000, 82000]]],
                    ['name' => 'iPhone 14', 'slug' => 'iphone-14', 'image' => '/images/models/phone.svg', 'variants' => [['6 GB', '128 GB', 42000, 52000], ['6 GB', '256 GB', 51000, 61000]]],
                    ['name' => 'iPhone 13', 'slug' => 'iphone-13', 'image' => '/images/models/phone.svg', 'variants' => [['4 GB', '128 GB', 22000, 24400], ['4 GB', '256 GB', 27000, 30000]]],
                ],
            ],
            'Samsung' => [
                'logo' => '/images/models/phone.svg',
                'models' => [
                    ['name' => 'Galaxy S24 Ultra', 'slug' => 'galaxy-s24-ultra', 'image' => '/images/models/phone.svg', 'variants' => [['12 GB', '256 GB', 78000, 88000], ['12 GB', '512 GB', 88000, 98000]]],
                    ['name' => 'Galaxy S23', 'slug' => 'galaxy-s23', 'image' => '/images/models/phone.svg', 'variants' => [['8 GB', '128 GB', 43000, 51000], ['8 GB', '256 GB', 50000, 58000]]],
                    ['name' => 'Galaxy A54', 'slug' => 'galaxy-a54', 'image' => '/images/models/phone.svg', 'variants' => [['8 GB', '128 GB', 21000, 25000], ['8 GB', '256 GB', 24000, 28000]]],
                ],
            ],
            'Xiaomi' => [
                'logo' => '/images/models/phone.svg',
                'models' => [
                    ['name' => 'Xiaomi 14 Pro', 'slug' => 'xiaomi-14-pro', 'image' => '/images/models/phone.svg', 'variants' => [['12 GB', '256 GB', 47000, 55000], ['16 GB', '512 GB', 58000, 66000]]],
                    ['name' => 'Redmi Note 13 Pro', 'slug' => 'redmi-note-13-pro', 'image' => '/images/models/phone.svg', 'variants' => [['8 GB', '128 GB', 17000, 21000], ['12 GB', '256 GB', 21000, 25000]]],
                ],
            ],
            'Vivo' => [
                'logo' => '/images/models/phone.svg',
                'models' => [
                    ['name' => 'Vivo V30 Pro', 'slug' => 'vivo-v30-pro', 'image' => '/images/models/phone.svg', 'variants' => [['12 GB', '256 GB', 32000, 38000], ['12 GB', '512 GB', 38000, 44000]]],
                    ['name' => 'Vivo X100', 'slug' => 'vivo-x100', 'image' => '/images/models/phone.svg', 'variants' => [['12 GB', '256 GB', 42000, 49000], ['16 GB', '512 GB', 52000, 59000]]],
                ],
            ],
            'OnePlus' => [
                'logo' => '/images/models/phone.svg',
                'models' => [
                    ['name' => 'OnePlus 12', 'slug' => 'oneplus-12', 'image' => '/images/models/phone.svg', 'variants' => [['12 GB', '256 GB', 47000, 56000], ['16 GB', '512 GB', 56000, 65000]]],
                    ['name' => 'OnePlus Nord 3', 'slug' => 'oneplus-nord-3', 'image' => '/images/models/phone.svg', 'variants' => [['8 GB', '128 GB', 22000, 27000], ['16 GB', '256 GB', 28000, 33000]]],
                ],
            ],
        ];

        $brandIndex = 0;

        foreach ($catalog as $brandName => $brandData) {
            $brandIndex++;
            $brand = Brand::updateOrCreate(
                ['slug' => Str::slug($brandName)],
                [
                    'uuid' => (string) Str::uuid(),
                    'name' => $brandName,
                    'logo_url' => $brandData['logo'],
                    'is_active' => true,
                    'is_popular' => true,
                    'sort_order' => $brandIndex,
                    'meta_title' => 'Sell Old '.$brandName.' Mobile Phones',
                    'meta_description' => 'Sell your old '.$brandName.' phone and get an instant quote.',
                ]
            );

            foreach ($brandData['models'] as $modelIndex => $modelData) {
                $model = MobileModel::updateOrCreate(
                    ['brand_id' => $brand->id, 'slug' => $modelData['slug']],
                    [
                        'uuid' => (string) Str::uuid(),
                        'name' => $modelData['name'],
                        'image_url' => $modelData['image'],
                        'is_active' => true,
                        'is_top_selling' => true,
                        'sort_order' => $modelIndex + 1,
                        'meta_title' => 'Sell Old '.$modelData['name'].' at Best Price',
                        'meta_description' => 'Check the exact selling price of your '.$modelData['name'].'.',
                    ]
                );

                foreach ($modelData['variants'] as $variantData) {
                    [$ram, $storage, $basePrice, $maximumPrice] = $variantData;

                    ModelVariant::updateOrCreate(
                        ['model_id' => $model->id, 'name' => $ram.' / '.$storage],
                        [
                            'uuid' => (string) Str::uuid(),
                            'ram_gb' => $ram,
                            'storage_gb' => $storage,
                            'base_price' => $basePrice,
                            'maximum_price' => $maximumPrice,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}

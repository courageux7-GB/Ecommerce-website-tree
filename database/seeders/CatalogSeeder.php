<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttributeValue;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories matching lobolenha.pt (exact labels, subtitles & homepage images)
        $categoriesData = [
            ['slug' => 'lenha', 'name' => 'Lenha', 'description' => 'Faia, carvalho, freixo, bétula…', 'image_path' => 'images/lobolenha/home/cat-lenha.jpg', 'is_featured' => true, 'sort_order' => 1],
            ['slug' => 'briquetes', 'name' => 'Briquetes', 'description' => 'De dia e de noite, à palete', 'image_path' => 'images/lobolenha/home/cat-briquetes.jpg', 'is_featured' => true, 'sort_order' => 2],
            ['slug' => 'pellets', 'name' => 'Pellets', 'description' => 'ENplus A1 e DINplus, sacos de 15 kg', 'image_path' => 'images/lobolenha/home/cat-pellets.jpg', 'is_featured' => true, 'sort_order' => 3],
            ['slug' => 'salamandras', 'name' => 'Salamandras', 'description' => 'De 5,5 a 15 kW, a lenha, a pellets ou mistas.', 'image_path' => 'images/lobolenha/home/cat-salamandras-lenha.jpg', 'is_featured' => false, 'sort_order' => 4],
            ['slug' => 'caldeiras-a-pellets', 'name' => 'Caldeiras a pellets', 'description' => 'Para aquecimento central', 'image_path' => 'images/lobolenha/home/cat-caldeiras-pellets.png', 'is_featured' => true, 'sort_order' => 7],
            ['slug' => 'acessorios', 'name' => 'Acessórios', 'description' => 'Manutenção e limpeza', 'image_path' => 'images/lobolenha/home/cat-acessorios.png', 'is_featured' => true, 'sort_order' => 8],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $salamandrasSub = [
            ['slug' => 'salamandras-a-lenha', 'name' => 'Salamandras a lenha', 'description' => 'De 6 a 14 kW', 'image_path' => 'images/lobolenha/home/cat-salamandras-lenha.jpg', 'is_featured' => true, 'sort_order' => 4],
            ['slug' => 'salamandras-a-pellets', 'name' => 'Salamandras a pellets', 'description' => 'De 5,5 a 15 kW', 'image_path' => 'images/lobolenha/home/cat-salamandras-pellets.png', 'is_featured' => true, 'sort_order' => 5],
            ['slug' => 'salamandras-hidro', 'name' => 'Salamandras hidro', 'description' => 'Ligam ao aquecimento central', 'image_path' => 'images/lobolenha/home/cat-salamandras-hidro.png', 'is_featured' => true, 'sort_order' => 6],
        ];

        foreach ($salamandrasSub as $sub) {
            $categories[$sub['slug']] = Category::updateOrCreate(
                ['slug' => $sub['slug']],
                array_merge($sub, ['parent_id' => $categories['salamandras']->id])
            );
        }

        // 2. Technical Attributes
        $attributesData = [
            ['code' => 'madeira', 'name' => 'Madeira', 'unit' => null, 'is_filterable' => true, 'sort_order' => 1],
            ['code' => 'humidade', 'name' => 'Humidade residual', 'unit' => '%', 'is_filterable' => false, 'sort_order' => 2],
            ['code' => 'comprimento', 'name' => 'Comprimento', 'unit' => 'cm', 'is_filterable' => true, 'sort_order' => 3],
            ['code' => 'diametro', 'name' => 'Diâmetro', 'unit' => 'cm', 'is_filterable' => false, 'sort_order' => 4],
            ['code' => 'poder_calorifico', 'name' => 'Poder calorífico', 'unit' => 'kWh/kg', 'is_filterable' => false, 'sort_order' => 5],
            ['code' => 'dimensoes', 'name' => 'Dimensões da palete', 'unit' => 'cm', 'is_filterable' => false, 'sort_order' => 6],
            ['code' => 'volume', 'name' => 'Volume', 'unit' => 'm³', 'is_filterable' => false, 'sort_order' => 7],
            ['code' => 'certificacao', 'name' => 'Certificação', 'unit' => null, 'is_filterable' => false, 'sort_order' => 8],
            ['code' => 'potencia', 'name' => 'Potência nominal', 'unit' => 'kW', 'is_filterable' => true, 'sort_order' => 9],
        ];

        $attributes = [];
        foreach ($attributesData as $attr) {
            $attributes[$attr['code']] = ProductAttribute::updateOrCreate(['code' => $attr['code']], $attr);
        }

        // 3. Exact Homepage & Core Catalog Products with Exact lobolenha.pt Images
        $products = [
            // --- 4 MAIS VENDIDOS (exact order & images from lobolenha.pt homepage) ---
            [
                'category' => 'briquetes',
                'slug' => 'palete-briquetes-redondos-faia-96x10kg',
                'name' => 'Palete de briquetes de faia, 96 × 10 kg',
                'badge_text' => 'PALETE · 960 KG',
                'short_description' => 'Briquetes de madeira de faia 100 % natural, alto poder calorífico e baixa humidade.',
                'image_path' => 'images/lobolenha/home/mv-briquetes-faia.jpg',
                'is_featured' => true,
                'is_bestseller' => true,
                'sort_order' => 1,
                'variants' => [
                    ['sku' => 'RO10100_96', 'label' => '1 palete (96 × 10 kg)', 'price' => 449.00, 'weight_kg' => 960, 'packaging' => '96 pacotes de 10 kg', 'pallet_count' => 1, 'stock_quantity' => 30, 'is_default' => true],
                ],
                'attrs' => [
                    'madeira' => 'Faia',
                    'humidade' => '< 5 %',
                    'comprimento' => '30 cm',
                    'diametro' => '9,8 cm',
                    'poder_calorifico' => '5,2 kWh/kg',
                    'dimensoes' => '170 × 120 × 80 cm',
                    'certificacao' => '70 % PEFC',
                ],
            ],
            [
                'category' => 'briquetes',
                'slug' => 'palete-briquetes-noite-eo2',
                'name' => 'Palete de briquetes de noite EO2',
                'badge_text' => 'LONGA DURAÇÃO',
                'short_description' => 'Combustão lenta até 8 horas para manter a brasa durante toda a noite.',
                'image_path' => 'images/lobolenha/home/mv-briquetes-noite-eo2.jpg',
                'is_featured' => true,
                'is_bestseller' => true,
                'sort_order' => 2,
                'variants' => [
                    ['sku' => 'EO2-NOITE-1', 'label' => '1 palete', 'price' => 467.00, 'weight_kg' => 960, 'packaging' => 'Palete completa', 'pallet_count' => 1, 'stock_quantity' => 20, 'is_default' => true],
                ],
                'attrs' => [
                    'madeira' => 'Carvalho e Faia',
                    'humidade' => '< 8 %',
                    'poder_calorifico' => '4,9 kWh/kg',
                ],
            ],
            [
                'category' => 'briquetes',
                'slug' => 'palete-540-briquetes-carvalho-faia',
                'name' => 'Palete de 540 briquetes carvalho-faia',
                'badge_text' => 'PALETE · 900 KG',
                'short_description' => 'Briquetes ecológicos de alto rendimento em carvalho e faia.',
                'image_path' => 'images/lobolenha/home/mv-540-briquetes.jpg',
                'is_featured' => true,
                'is_bestseller' => true,
                'sort_order' => 3,
                'variants' => [
                    ['sku' => 'BRQ-CF-540', 'label' => 'Palete completa (540 un.)', 'price' => 399.00, 'weight_kg' => 900, 'packaging' => '540 briquetes', 'pallet_count' => 1, 'stock_quantity' => 35, 'is_default' => true],
                ],
                'attrs' => [
                    'madeira' => 'Carvalho / Faia',
                    'humidade' => '< 8 %',
                    'poder_calorifico' => '5,0 kWh/kg',
                ],
            ],
            [
                'category' => 'briquetes',
                'slug' => 'meia-palete-270-briquetes-dia',
                'name' => 'Meia palete, 270 briquetes de dia',
                'badge_text' => 'MEIA PALETE · 450 KG',
                'short_description' => 'Meia palete com 270 briquetes ecológicos de dia, ideal para espaços reduzidos.',
                'image_path' => 'images/lobolenha/home/mv-meia-palete-270.jpg',
                'is_featured' => true,
                'is_bestseller' => true,
                'sort_order' => 4,
                'variants' => [
                    ['sku' => 'BRQ-CF-270', 'label' => 'Meia palete (270 un.)', 'price' => 249.00, 'weight_kg' => 450, 'packaging' => '270 briquetes', 'pallet_count' => 1, 'stock_quantity' => 40, 'is_default' => true],
                ],
                'attrs' => [
                    'madeira' => 'Carvalho / Faia',
                    'humidade' => '< 8 %',
                    'poder_calorifico' => '5,0 kWh/kg',
                ],
            ],

            // --- 4 SALAMANDRAS HOMEPAGE (exact order, subtitles, prices & images) ---
            [
                'category' => 'salamandras-a-pellets',
                'slug' => 'salamandra-pellets-belleza-smile-5-5kw',
                'name' => 'Salamandra a pellets Belleza Smile',
                'badge_text' => '5,5 KW · WI-FI',
                'short_description' => '5,5 kW · controlo por smartphone',
                'image_path' => 'images/lobolenha/home/sal-belleza-smile.png',
                'is_featured' => true,
                'is_bestseller' => false,
                'sort_order' => 1,
                'variants' => [
                    ['sku' => 'SAL-SMILE-55', 'label' => 'Preto · 5,5 kW', 'price' => 780.00, 'weight_kg' => 68, 'packaging' => 'Palete protegida', 'pallet_count' => 1, 'stock_quantity' => 10, 'is_default' => true],
                ],
                'attrs' => ['potencia' => '5,5 kW'],
            ],
            [
                'category' => 'salamandras-a-lenha',
                'slug' => 'salamandra-mista-invicta-carolo-mix-6-5kw',
                'name' => 'Salamandra mista Invicta Carolo Mix',
                'badge_text' => '6,5 KW · MISTA',
                'short_description' => '6,5 kW · lenha e pellets',
                'image_path' => 'images/lobolenha/home/sal-invicta-carolo-mix.png',
                'is_featured' => true,
                'is_bestseller' => false,
                'sort_order' => 2,
                'variants' => [
                    ['sku' => 'SAL-CAROLO-65', 'label' => 'Preto · 6,5 kW', 'price' => 1058.00, 'weight_kg' => 142, 'packaging' => 'Palete protegida', 'pallet_count' => 1, 'stock_quantity' => 8, 'is_default' => true],
                ],
                'attrs' => ['potencia' => '6,5 kW'],
            ],
            [
                'category' => 'salamandras-a-pellets',
                'slug' => 'salamandra-pellets-emaflam-reva-9kw-wifi',
                'name' => 'Salamandra a pellets Emaflam Reva',
                'badge_text' => '9 KW · WI-FI',
                'short_description' => '9 kW · Wi-Fi incluído',
                'image_path' => 'images/lobolenha/home/sal-emaflam-reva.png',
                'is_featured' => true,
                'is_bestseller' => false,
                'sort_order' => 3,
                'variants' => [
                    ['sku' => 'SAL-REVA-90', 'label' => 'Preto · 9 kW', 'price' => 1198.00, 'weight_kg' => 95, 'packaging' => 'Palete protegida', 'pallet_count' => 1, 'stock_quantity' => 7, 'is_default' => true],
                ],
                'attrs' => ['potencia' => '9 kW'],
            ],
            [
                'category' => 'salamandras-a-pellets',
                'slug' => 'salamandra-pellets-belleza-veronica-15kw',
                'name' => 'Salamandra a pellets Belleza Veronica',
                'badge_text' => '15 KW · PROGRAMÁVEL',
                'short_description' => '15 kW · programável',
                'image_path' => 'images/lobolenha/home/sal-belleza-veronica.png',
                'is_featured' => true,
                'is_bestseller' => false,
                'sort_order' => 4,
                'variants' => [
                    ['sku' => 'SAL-VERONICA-15', 'label' => 'Branco · 15 kW', 'price' => 998.00, 'weight_kg' => 110, 'packaging' => 'Palete protegida', 'pallet_count' => 1, 'stock_quantity' => 9, 'is_default' => true],
                ],
                'attrs' => ['potencia' => '15 kW'],
            ],

            // --- OTHER CORE PRODUCTS ---
            [
                'category' => 'lenha',
                'slug' => 'palete-lenha-betula-25cm',
                'name' => 'Palete de Lenha de Bétula Rachada, Seca em Estufa, 25 cm',
                'badge_text' => 'PALETE · 800 KG',
                'short_description' => 'Lenha de bétula rachada e seca em estufa (< 20 % humidade), pronta a queimar.',
                'image_path' => 'images/lobolenha/home/cat-lenha.jpg',
                'is_featured' => false,
                'is_bestseller' => false,
                'sort_order' => 5,
                'variants' => [
                    ['sku' => 'BE12100-1', 'label' => '1 palete', 'price' => 409.00, 'weight_kg' => 800, 'packaging' => 'Palete completa', 'pallet_count' => 1, 'stock_quantity' => 25, 'is_default' => true],
                    ['sku' => 'BE12100-2', 'label' => '2 paletes', 'price' => 363.55, 'weight_kg' => 800, 'packaging' => 'Pack 2 paletes (preço unitário)', 'pallet_count' => 2, 'stock_quantity' => 18],
                    ['sku' => 'BE12100-3', 'label' => '3 paletes', 'price' => 354.21, 'weight_kg' => 800, 'packaging' => 'Pack 3 paletes (preço unitário)', 'pallet_count' => 3, 'stock_quantity' => 12],
                    ['sku' => 'BE12100-5', 'label' => '5 paletes', 'price' => 344.86, 'weight_kg' => 800, 'packaging' => 'Pack 5 paletes (preço unitário)', 'pallet_count' => 5, 'stock_quantity' => 8],
                ],
                'attrs' => [
                    'madeira' => 'Bétula',
                    'humidade' => '< 20 %',
                    'comprimento' => '25 cm',
                    'diametro' => '8 a 15 cm',
                    'volume' => '1,8 m³ (estéreo)',
                    'dimensoes' => '85 × 120 × 200 cm',
                ],
            ],
            [
                'category' => 'salamandras-a-lenha',
                'slug' => 'salamandra-nera-13kw',
                'name' => 'Salamandra a Lenha Plamen Nera 13 kW',
                'badge_text' => '13 KW · FERRO FUNDIDO',
                'short_description' => 'Salamandra a lenha Plamen de alta eficiência.',
                'image_path' => 'images/lobolenha/home/promo-salamandra-nera.jpg',
                'is_featured' => false,
                'is_bestseller' => false,
                'sort_order' => 6,
                'variants' => [
                    ['sku' => 'SAL-NERA-13', 'label' => 'Preto antracite · 13 kW', 'price' => 1230.00, 'weight_kg' => 155, 'packaging' => 'Palete protegida', 'pallet_count' => 1, 'stock_quantity' => 6, 'is_default' => true],
                ],
                'attrs' => ['potencia' => '13 kW', 'dimensoes' => '48 × 49 × 118 cm'],
            ],
            [
                'category' => 'pellets',
                'slug' => 'palete-pellets-enplus-a1-70-sacos',
                'name' => 'Palete de Pellets Certificados ENplus A1 (70 × 15 kg)',
                'badge_text' => 'ENPLUS A1 · 1050 KG',
                'short_description' => 'Pellets de pinho 100 % natural com certificação ENplus A1.',
                'image_path' => 'images/lobolenha/home/cat-pellets.jpg',
                'is_featured' => false,
                'is_bestseller' => false,
                'sort_order' => 7,
                'variants' => [
                    ['sku' => 'PEL-A1-70', 'label' => '1 palete (70 sacos de 15 kg)', 'price' => 389.00, 'weight_kg' => 1050, 'packaging' => '70 sacos × 15 kg', 'pallet_count' => 1, 'stock_quantity' => 45, 'is_default' => true],
                ],
                'attrs' => ['madeira' => 'Pinho', 'humidade' => '< 10 %', 'diametro' => '6 mm', 'poder_calorifico' => '4,8 kWh/kg', 'certificacao' => 'ENplus A1'],
            ],
            [
                'category' => 'caldeiras-a-pellets',
                'slug' => 'caldeira-pellets-20kw',
                'name' => 'Caldeira a Pellets Automática 20 kW',
                'badge_text' => '20 KW · CLASSE A+',
                'short_description' => 'Caldeira automática para aquecimento central de habitações.',
                'image_path' => 'images/lobolenha/home/cat-caldeiras-pellets.png',
                'is_featured' => false,
                'is_bestseller' => false,
                'sort_order' => 8,
                'variants' => [
                    ['sku' => 'CALD-PEL-20', 'label' => '20 kW', 'price' => 2890.00, 'weight_kg' => 240, 'packaging' => 'Palete reforçada', 'pallet_count' => 1, 'stock_quantity' => 4, 'is_default' => true],
                ],
                'attrs' => ['potencia' => '20 kW'],
            ],
            [
                'category' => 'acessorios',
                'slug' => 'conjunto-manutencao-salamandra',
                'name' => 'Conjunto de Manutenção e Limpeza para Salamandra',
                'badge_text' => 'MANUTENÇÃO',
                'short_description' => 'Acessórios essenciais para manutenção e limpeza diária da sua salamandra.',
                'image_path' => 'images/lobolenha/home/cat-acessorios.png',
                'is_featured' => false,
                'is_bestseller' => false,
                'sort_order' => 9,
                'variants' => [
                    ['sku' => 'ACC-MANUT-01', 'label' => 'Conjunto completo', 'price' => 49.90, 'weight_kg' => 4.2, 'packaging' => 'Caixa cartão', 'pallet_count' => 0, 'stock_quantity' => 60, 'is_default' => true],
                ],
                'attrs' => [],
            ],
        ];

        foreach ($products as $pData) {
            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'category_id' => $categories[$pData['category']]->id,
                    'name' => $pData['name'],
                    'badge_text' => $pData['badge_text'] ?? null,
                    'short_description' => $pData['short_description'] ?? null,
                    'description' => $pData['short_description'] ?? null,
                    'is_active' => true,
                    'is_featured' => $pData['is_featured'] ?? false,
                    'is_bestseller' => $pData['is_bestseller'] ?? false,
                    'allow_quote_request' => true,
                    'sort_order' => $pData['sort_order'] ?? 10,
                ]
            );

            if (! empty($pData['image_path'])) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'is_primary' => true],
                    [
                        'path' => $pData['image_path'],
                        'alt_text' => $pData['name'],
                        'sort_order' => 1,
                    ]
                );
            }

            foreach ($pData['variants'] as $vIndex => $vData) {
                $variant = ProductVariant::updateOrCreate(
                    ['sku' => $vData['sku']],
                    array_merge($vData, [
                        'product_id' => $product->id,
                        'is_default' => $vData['is_default'] ?? false,
                        'is_active' => true,
                        'sort_order' => $vIndex + 1,
                    ])
                );

                foreach ($pData['attrs'] ?? [] as $attrCode => $attrValue) {
                    if (isset($attributes[$attrCode])) {
                        VariantAttributeValue::updateOrCreate(
                            [
                                'product_variant_id' => $variant->id,
                                'product_attribute_id' => $attributes[$attrCode]->id,
                            ],
                            ['value' => $attrValue]
                        );
                    }
                }
            }
        }
    }
}

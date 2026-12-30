<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttributeValue;
use Illuminate\Database\Seeder;

class LenhaCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $lenhaCategory = Category::where('slug', 'lenha')->firstOrFail();
        $attributes = ProductAttribute::pluck('id', 'code');

        $items = [
            ['slug' => 'palete-lenha-carvalho-25cm', 'name' => 'Palete de Lenha de Carvalho Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 800 KG', 'price' => 410.28, 'from' => false, 'weight' => 800, 'wood' => 'Carvalho', 'len' => '25 cm', 'img' => 'palete-lenha-carvalho-25cm.jpg'],
            ['slug' => 'palete-lenha-betula-25cm', 'name' => 'Palete de Lenha de Bétula Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 800 KG', 'price' => 409.00, 'from' => true, 'from_price' => 344.86, 'weight' => 800, 'wood' => 'Bétula', 'len' => '25 cm', 'img' => 'palete-lenha-betula-25cm.jpg'],
            ['slug' => 'palete-lenha-freixo-25cm', 'name' => 'Palete de Lenha de Freixo Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 800 KG', 'price' => 429.00, 'from' => true, 'from_price' => 372.90, 'weight' => 800, 'wood' => 'Freixo', 'len' => '25 cm', 'img' => 'palete-lenha-freixo-25cm.jpg'],
            ['slug' => 'palete-premium-lenha-amieiro-25cm', 'name' => 'Palete Premium de Lenha de Amieiro Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 329.00, 'from' => true, 'from_price' => 249.00, 'weight' => 400, 'wood' => 'Amieiro', 'len' => '25 cm', 'img' => 'palete-premium-lenha-amieiro-25cm.jpg'],
            ['slug' => 'palete-premium-lenha-faia-33cm', 'name' => 'Palete Premium de Lenha de Faia Rachada, Seca em Estufa, 33 cm', 'badge' => 'PALETE · 800 KG', 'price' => 459.00, 'from' => false, 'weight' => 800, 'wood' => 'Faia', 'len' => '33 cm', 'img' => 'palete-premium-lenha-faia-33cm.jpg'],
            ['slug' => 'palete-lenha-carvalho-33cm', 'name' => 'Palete de Lenha de Carvalho Rachada, Seca em Estufa, 33 cm', 'badge' => 'PALETE · 800 KG', 'price' => 439.00, 'from' => false, 'weight' => 800, 'wood' => 'Carvalho', 'len' => '33 cm', 'img' => 'palete-lenha-carvalho-33cm.jpg'],
            ['slug' => 'palete-lenha-faia-25cm', 'name' => 'Palete de Lenha de Faia Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 389.00, 'from' => true, 'from_price' => 309.00, 'weight' => 400, 'wood' => 'Faia', 'len' => '25 cm', 'img' => 'palete-lenha-faia-25cm.jpg'],
            ['slug' => 'palete-lenha-carvalho-33cm-pronta-a-queimar', 'name' => 'Palete de Lenha de Carvalho Rachada, Seca em Estufa, 33 cm – Pronta a Queimar', 'badge' => 'PALETE · 800 KG', 'price' => 439.00, 'from' => false, 'weight' => 800, 'wood' => 'Carvalho', 'len' => '33 cm', 'img' => 'palete-lenha-carvalho-33cm-pronta-a-queimar.jpg'],
            ['slug' => 'palete-lenha-mista-betula-freixo-25cm-completa', 'name' => 'Palete de Lenha Mista Bétula e Freixo, Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 800 KG', 'price' => 449.00, 'from' => false, 'weight' => 800, 'wood' => 'Bétula e Freixo', 'len' => '25 cm', 'img' => 'palete-lenha-mista-betula-freixo-25cm-completa.jpg'],
            ['slug' => 'meia-palete-lenha-mista-betula-freixo-25cm', 'name' => 'Meia Palete de Lenha Mista Bétula e Freixo, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 299.00, 'from' => true, 'from_price' => 279.00, 'weight' => 400, 'wood' => 'Bétula e Freixo', 'len' => '25 cm', 'img' => 'meia-palete-lenha-mista-betula-freixo-25cm.jpg'],
            ['slug' => '88-redes-lenha-betula-25cm', 'name' => '88 Redes de Lenha de Bétula Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 999 KG', 'price' => 429.00, 'from' => true, 'from_price' => 389.00, 'weight' => 999, 'wood' => 'Bétula', 'len' => '25 cm', 'img' => '88-redes-lenha-betula-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-carpino-25cm', 'name' => 'Meia Palete de Lenha de Carpino Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 319.00, 'from' => true, 'from_price' => 299.00, 'weight' => 400, 'wood' => 'Carpino', 'len' => '25 cm', 'img' => 'meia-palete-lenha-carpino-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-amieiro-25cm', 'name' => 'Meia Palete de Lenha de Amieiro Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 269.00, 'from' => true, 'from_price' => 249.00, 'weight' => 400, 'wood' => 'Amieiro', 'len' => '25 cm', 'img' => 'meia-palete-lenha-amieiro-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-faia-25cm', 'name' => 'Meia Palete de Lenha de Faia Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 309.00, 'from' => false, 'weight' => 400, 'wood' => 'Faia', 'len' => '25 cm', 'img' => 'meia-palete-lenha-faia-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-freixo-25cm', 'name' => 'Meia Palete de Lenha de Freixo Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 299.00, 'from' => true, 'from_price' => 279.00, 'weight' => 400, 'wood' => 'Freixo', 'len' => '25 cm', 'img' => 'meia-palete-lenha-freixo-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-betula-25cm', 'name' => 'Meia Palete de Lenha de Bétula Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 279.00, 'from' => true, 'from_price' => 259.00, 'weight' => 400, 'wood' => 'Bétula', 'len' => '25 cm', 'img' => 'meia-palete-lenha-betula-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-carvalho-premium-25cm', 'name' => 'Meia Palete de Lenha de Carvalho Premium, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 269.00, 'from' => false, 'weight' => 400, 'wood' => 'Carvalho', 'len' => '25 cm', 'img' => 'meia-palete-lenha-carvalho-premium-25cm.jpg'],
            ['slug' => 'palete-lenha-carpino-25cm', 'name' => 'Palete de Lenha de Carpino Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 339.00, 'from' => true, 'from_price' => 299.00, 'weight' => 400, 'wood' => 'Carpino', 'len' => '25 cm', 'img' => 'palete-lenha-carpino-25cm.jpg'],
            ['slug' => 'meia-palete-lenha-carvalho-25cm', 'name' => 'Meia Palete de Lenha de Carvalho Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 400 KG', 'price' => 269.00, 'from' => false, 'weight' => 400, 'wood' => 'Carvalho', 'len' => '25 cm', 'img' => 'meia-palete-lenha-carvalho-25cm.jpg'],
            ['slug' => '88-redes-lenha-carvalho-25cm', 'name' => '88 Redes de Lenha de Carvalho Seca em Estufa, 25 cm', 'badge' => 'PALETE · 999 KG', 'price' => 452.33, 'from' => false, 'weight' => 999, 'wood' => 'Carvalho', 'len' => '25 cm', 'img' => '88-redes-lenha-carvalho-25cm.png'],
            ['slug' => '88-redes-lenha-freixo-25cm', 'name' => 'Lenha de Freixo Rachada, Seca em Estufa, 25 cm – 88 Redes Práticas', 'badge' => 'PALETE · 999 KG', 'price' => 499.00, 'from' => false, 'weight' => 999, 'wood' => 'Freixo', 'len' => '25 cm', 'img' => '88-redes-lenha-freixo-25cm.png'],
            ['slug' => '88-redes-lenha-freixo-30-33cm', 'name' => '88 Redes de Lenha de Freixo Rachada, Seca em Estufa, 30–33 cm', 'badge' => 'PALETE · 999 KG', 'price' => 449.00, 'from' => false, 'weight' => 999, 'wood' => 'Freixo', 'len' => '30–33 cm', 'img' => '88-redes-lenha-freixo-30-33cm.png'],
            ['slug' => '88-redes-lenha-amieiro-25cm', 'name' => '88 Redes de Lenha de Amieiro Rachada, Seca em Estufa, 25 cm', 'badge' => 'PALETE · 999 KG', 'price' => 399.00, 'from' => true, 'from_price' => 359.00, 'weight' => 999, 'wood' => 'Amieiro', 'len' => '25 cm', 'img' => '88-redes-lenha-amieiro-25cm.jpg'],
        ];

        foreach ($items as $idx => $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $lenhaCategory->id,
                    'name' => $item['name'],
                    'badge_text' => $item['badge'],
                    'short_description' => "Lenha de {$item['wood']} seca em estufa (< 20 % humidade), pronta a queimar.",
                    'description' => "Lenha de {$item['wood']} rachada e seca em estufa com humidade residual inferior a 20 %, entregue em palete diretamente em sua casa.",
                    'is_active' => true,
                    'allow_quote_request' => true,
                    'sort_order' => $idx + 1,
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'path' => 'images/lobolenha/lenha/'.$item['img'],
                    'alt_text' => $item['name'],
                    'sort_order' => 1,
                ]
            );

            // Preserve detailed BE12100 variants already seeded for palete-lenha-betula-25cm
            if ($item['slug'] === 'palete-lenha-betula-25cm') {
                continue;
            }

            $skuBase = 'LN-'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);
            $packaging = str_contains($item['slug'], '88-redes')
                ? '88 redes em palete'
                : (str_contains($item['slug'], 'meia-palete') ? 'Meia palete' : 'Palete completa');

            $variantsToCreate = [
                ['sku' => "{$skuBase}-1", 'label' => '1 palete', 'price' => $item['price'], 'pallet_count' => 1, 'is_default' => true],
            ];

            if (! empty($item['from']) && ! empty($item['from_price'])) {
                $variantsToCreate[] = [
                    'sku' => "{$skuBase}-3",
                    'label' => '3 paletes (preço unitário)',
                    'price' => $item['from_price'],
                    'pallet_count' => 3,
                    'is_default' => false,
                ];
            }

            foreach ($variantsToCreate as $vIdx => $v) {
                $variant = ProductVariant::updateOrCreate(
                    ['sku' => $v['sku']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'price' => $v['price'],
                        'weight_kg' => $item['weight'],
                        'packaging' => $packaging,
                        'pallet_count' => $v['pallet_count'],
                        'stock_quantity' => 20,
                        'is_default' => $v['is_default'],
                        'is_active' => true,
                        'sort_order' => $vIdx + 1,
                    ]
                );

                foreach ([
                    'madeira' => $item['wood'],
                    'humidade' => '< 20 %',
                    'comprimento' => $item['len'],
                ] as $code => $val) {
                    if (isset($attributes[$code])) {
                        VariantAttributeValue::updateOrCreate(
                            ['product_variant_id' => $variant->id, 'product_attribute_id' => $attributes[$code]],
                            ['value' => $val]
                        );
                    }
                }
            }
        }
    }
}

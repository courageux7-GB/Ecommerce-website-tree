<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttributeValue;
use Illuminate\Database\Seeder;

class BriquetesCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'briquetes')->firstOrFail();
        $attributes = ProductAttribute::pluck('id', 'code');

        $items = [
            ['slug' => 'toro-lareira-giant-flames-700g', 'name' => 'Toro de Lareira Giant Flames FSC 700 g – Madeira Prensada Ecológica', 'badge' => 'GIANT FLAMES', 'price' => 5.00, 'from' => true, 'alt_price' => 9.50, 'weight' => 0.7, 'img' => 'toro-lareira-giant-flames-700g.jpg', 'bestseller' => false],
            ['slug' => 'palete-540-briquetes-carvalho-faia', 'name' => 'Palete de 540 Briquetes de Carvalho e Faia – Ecológicos e de Alto Rendimento', 'badge' => 'PALETE · 1000 KG', 'price' => 399.00, 'from' => false, 'weight' => 1000, 'img' => 'palete-540-briquetes-carvalho-faia.jpg', 'bestseller' => true],
            ['slug' => 'toros-lareira-giant-flames-12x700g', 'name' => 'Acendalhas-Toro Giant Flames FSC – Pack 12 × 700 g (8,4 kg) com Bio-Cera', 'badge' => 'GIANT FLAMES', 'price' => 5.00, 'from' => true, 'alt_price' => 29.00, 'weight' => 8.4, 'img' => 'toros-lareira-giant-flames-12x700g.jpg', 'bestseller' => false],
            ['slug' => 'briquetes-dia-carvalho-faia-longa-duracao', 'name' => 'Briquetes de Dia de Carvalho e Faia – Alto Rendimento e Longa Duração', 'badge' => 'PALETE · 999 KG', 'price' => 1713.50, 'from' => false, 'weight' => 999, 'img' => 'briquetes-dia-carvalho-faia-longa-duracao.jpg', 'bestseller' => false],
            ['slug' => 'briquetes-dia-1620-unidades', 'name' => 'Briquetes de Dia de Alto Rendimento, 1620 Unidades Ecológicas', 'badge' => 'PALETE · 999 KG', 'price' => 249.00, 'from' => false, 'weight' => 999, 'img' => 'briquetes-dia-1620-unidades.jpg', 'bestseller' => false],
            ['slug' => 'briquetes-dia-mlle-buche-1080-unidades', 'name' => 'Briquetes de Dia Mlle Bûche: 1080 Unidades Ecológicas de Alto Rendimento', 'badge' => 'PALETE · 999 KG', 'price' => 765.00, 'from' => false, 'weight' => 999, 'img' => 'briquetes-dia-mlle-buche-1080-unidades.jpg', 'bestseller' => false],
            ['slug' => 'briquetes-dia-2160-unidades-carvalho-faia', 'name' => 'Briquetes de Dia, 2160 Unidades, Carvalho e Faia', 'badge' => 'PALETE · 999 KG', 'price' => 1477.00, 'from' => false, 'weight' => 999, 'img' => 'briquetes-dia-2160-unidades-carvalho-faia.jpg', 'bestseller' => false],
            ['slug' => 'briquetes-alto-rendimento-42-caixas', 'name' => 'Briquetes de Alto Rendimento – 42 Caixas Ecológicas', 'badge' => 'PALETE · 840 KG', 'price' => 339.00, 'from' => false, 'weight' => 840, 'img' => 'briquetes-alto-rendimento-42-caixas.jpg', 'bestseller' => false],
            ['slug' => 'meia-palete-270-briquetes-dia', 'name' => 'Meia Palete de Briquetes de Dia: 270 Briquetes Ecológicos de Madeira Francesa', 'badge' => 'PALETE · 500 KG', 'price' => 249.00, 'from' => false, 'weight' => 500, 'img' => 'meia-palete-270-briquetes-dia.jpg', 'bestseller' => true],
            ['slug' => 'palete-briquetes-noite-eo2', 'name' => 'Palete de Briquetes de Noite EO2 – Longa Duração, Aquecimento Económico', 'badge' => 'PALETE · 1000 KG', 'price' => 467.00, 'from' => false, 'weight' => 1000, 'img' => 'palete-briquetes-noite-eo2.jpg', 'bestseller' => true],
            ['slug' => 'palete-briquetes-dia-pivete-104-pacotes', 'name' => 'Palete de Briquetes de Dia Pivete – Alto Rendimento, 104 Pacotes', 'badge' => 'PALETE · 1000 KG', 'price' => 459.00, 'from' => false, 'weight' => 1000, 'img' => 'palete-briquetes-dia-pivete-104-pacotes.png', 'bestseller' => false],
            ['slug' => 'briquetes-pini-kay-premium-960kg', 'name' => 'Briquetes Pini Kay Premium – Calor Intenso e Chama Bonita, 960 kg', 'badge' => 'PALETE · 960 KG', 'price' => 449.00, 'from' => false, 'weight' => 960, 'img' => 'briquetes-pini-kay-premium-960kg.jpg', 'bestseller' => false],
            ['slug' => 'palete-briquetes-redondos-faia-96x10kg', 'name' => 'Palete de Briquetes Redondos de Faia Prensados 96 × 10 kg', 'badge' => 'PALETE · 960 KG', 'price' => 449.00, 'from' => false, 'weight' => 960, 'img' => 'palete-briquetes-redondos-faia-96x10kg.jpg', 'bestseller' => true],
        ];

        foreach ($items as $idx => $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'badge_text' => $item['badge'],
                    'short_description' => 'Briquetes ecológicos de madeira prensada de alto poder calorífico e baixa humidade.',
                    'description' => 'Briquetes de madeira 100 % natural, sem aditivos, com combustão limpa e elevado rendimento térmico.',
                    'is_active' => true,
                    'is_bestseller' => $item['bestseller'],
                    'allow_quote_request' => true,
                    'sort_order' => $idx + 1,
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'path' => 'images/lobolenha/briquetes/'.$item['img'],
                    'alt_text' => $item['name'],
                    'sort_order' => 1,
                ]
            );

            // Preserve existing SKUs for the 4 homepage bestsellers already seeded
            if ($product->variants()->exists()) {
                continue;
            }

            $skuBase = 'BRQ-'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);
            $variantsToCreate = [
                ['sku' => "{$skuBase}-1", 'label' => $item['weight'] >= 100 ? '1 palete' : 'Unidade / Pack', 'price' => $item['price'], 'pallet_count' => $item['weight'] >= 100 ? 1 : 0, 'is_default' => true],
            ];

            if (! empty($item['from']) && ! empty($item['alt_price'])) {
                $variantsToCreate[] = [
                    'sku' => "{$skuBase}-PACK",
                    'label' => 'Pack múltiplo',
                    'price' => $item['alt_price'],
                    'pallet_count' => 0,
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
                        'packaging' => $item['weight'] >= 100 ? 'Palete' : 'Pack',
                        'pallet_count' => $v['pallet_count'],
                        'stock_quantity' => 25,
                        'is_default' => $v['is_default'],
                        'is_active' => true,
                        'sort_order' => $vIdx + 1,
                    ]
                );

                foreach ([
                    'humidade' => '< 8 %',
                    'poder_calorifico' => '5,0 kWh/kg',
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

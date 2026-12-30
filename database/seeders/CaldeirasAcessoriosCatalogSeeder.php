<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttributeValue;
use Illuminate\Database\Seeder;

class CaldeirasAcessoriosCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $cats = Category::whereIn('slug', ['caldeiras-a-pellets', 'acessorios'])->pluck('id', 'slug');
        $attributes = ProductAttribute::pluck('id', 'code');

        // Clean up temporary placeholders so counts match lobolenha.pt exactly
        Product::whereIn('slug', [
            'caldeira-pellets-20kw',
            'conjunto-manutencao-salamandra',
            'acendalhas-ecologicas-caixa-100',
        ])->delete();

        $items = [
            [
                'cat' => 'caldeiras-a-pellets',
                'slug' => 'caldeira-pellets-biodom-27c5',
                'name' => 'Caldeira a Pellets BIODOM 27C5 com Depósito Integrado, Alto Rendimento',
                'badge' => 'PALETE · 300 KG',
                'price' => 6090.00,
                'weight' => 300,
                'sku' => 'CALD-BIODOM-27C5',
                'label' => 'BIODOM 27C5',
                'power' => '27 kW',
                'img' => 'caldeira-pellets-biodom-27c5.png',
                'short' => 'Caldeira automática a pellets com depósito integrado para aquecimento central.',
            ],
            [
                'cat' => 'caldeiras-a-pellets',
                'slug' => 'caldeira-pellets-biodom-lx-150kg',
                'name' => 'Caldeira a Pellets BIODOM LX com Depósito Integrado de 150 kg',
                'badge' => 'PALETE · 300 KG',
                'price' => 5290.00,
                'weight' => 300,
                'sku' => 'CALD-BIODOM-LX',
                'label' => 'BIODOM LX · Depósito 150 kg',
                'power' => '25 kW',
                'img' => 'caldeira-pellets-biodom-lx-150kg.png',
                'short' => 'Caldeira a pellets BIODOM LX com depósito integrado de 150 kg e elevada autonomia.',
            ],
            [
                'cat' => 'acessorios',
                'slug' => 'kit-manutencao-adagio-premium',
                'name' => 'Kit de Manutenção Completo ADAGIO Premium para Salamandra a Pellets e Lareira',
                'badge' => 'ADAGIO',
                'price' => 139.90,
                'weight' => 5,
                'sku' => 'ACC-ADAGIO-01',
                'label' => 'Kit completo ADAGIO',
                'power' => null,
                'img' => 'kit-manutencao-adagio-premium.png',
                'short' => 'Kit completo de manutenção e limpeza premium para salamandras a pellets e lareiras.',
            ],
        ];

        foreach ($items as $idx => $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $cats[$item['cat']],
                    'name' => $item['name'],
                    'badge_text' => $item['badge'],
                    'short_description' => $item['short'],
                    'description' => $item['short'],
                    'is_active' => true,
                    'allow_quote_request' => true,
                    'sort_order' => $idx + 1,
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'path' => 'images/lobolenha/caldeiras-acessorios/'.$item['img'],
                    'alt_text' => $item['name'],
                    'sort_order' => 1,
                ]
            );

            $variant = ProductVariant::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'product_id' => $product->id,
                    'label' => $item['label'],
                    'price' => $item['price'],
                    'weight_kg' => $item['weight'],
                    'packaging' => $item['weight'] >= 100 ? 'Palete reforçada' : 'Caixa',
                    'pallet_count' => $item['weight'] >= 100 ? 1 : 0,
                    'stock_quantity' => 10,
                    'is_default' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            if ($item['power'] && isset($attributes['potencia'])) {
                VariantAttributeValue::updateOrCreate(
                    ['product_variant_id' => $variant->id, 'product_attribute_id' => $attributes['potencia']],
                    ['value' => $item['power']]
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttributeValue;
use Illuminate\Database\Seeder;

class PelletsCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'pellets')->firstOrFail();
        $attributes = ProductAttribute::pluck('id', 'code');

        // Remove placeholder pellet product if present so count matches exact 32
        Product::where('slug', 'palete-pellets-enplus-a1-70-sacos')->delete();

        $items = [
            ['slug' => 'pellets-excellent-pellets-din-plus-en-plus-65x15kg', 'name' => 'Pellets de Madeira EXCELLENT PELLETS DIN Plus / EN Plus A1 – Palete 65 × 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 143.99, 'weight' => 975, 'img' => 'pellets-excellent-pellets-din-plus-en-plus-65x15kg.jpg'],
            ['slug' => 'pellets-limouzi-din-plus-pefc-66-sacos', 'name' => 'Pellets de Madeira LIMOUZI DIN Plus PEFC – Palete 66 Sacos de 15 kg', 'badge' => 'PALETE · 990 KG', 'price' => 161.99, 'weight' => 990, 'img' => 'pellets-limouzi-din-plus-pefc-66-sacos.jpg'],
            ['slug' => 'palete-72-sacos-pellets-premium-15kg', 'name' => 'Palete de 72 Sacos de Pellets de Madeira Premium de 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 278.00, 'weight' => 999, 'img' => 'palete-72-sacos-pellets-premium-15kg.png'],
            ['slug' => 'pellets-helios-premium-alto-rendimento-65-sacos', 'name' => 'Pellets HELIOS Premium de Alto Rendimento – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 399.00, 'weight' => 975, 'img' => 'pellets-helios-premium-alto-rendimento-65-sacos.jpg'],
            ['slug' => 'pellets-green-energy-65-sacos', 'name' => 'Pellets de Madeira Green Energy DIN Plus / EN Plus A1 – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 210.00, 'weight' => 975, 'img' => 'pellets-green-energy-65-sacos.jpg'],
            ['slug' => 'pellets-helios-premium-65-sacos', 'name' => 'Pellets de Madeira HELIOS Premium – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 265.00, 'weight' => 975, 'img' => 'pellets-helios-premium-65-sacos.jpg'],
            ['slug' => 'pellets-premium-100-naturais', 'name' => 'Pellets de Madeira Premium – Alto Rendimento, 100 % Naturais', 'badge' => 'PALETE · 975 KG', 'price' => 299.00, 'weight' => 975, 'img' => 'pellets-premium-100-naturais.png'],
            ['slug' => 'pellets-din-pellets-premium-65-sacos', 'name' => 'Palete Premium de Pellets DIN Pellets – 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 228.00, 'weight' => 975, 'img' => 'pellets-din-pellets-premium-65-sacos.jpg'],
            ['slug' => 'pellets-din-plus-lmk-65-sacos', 'name' => 'Pellets de Madeira DIN Plus de Resinosas – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 249.99, 'weight' => 975, 'img' => 'pellets-din-plus-lmk-65-sacos.jpg'],
            ['slug' => 'pellets-woodstock-premium-66-sacos', 'name' => 'Pellets de Madeira Woodstock Premium – Palete 66 Sacos de 15 kg', 'badge' => 'PALETE · 990 KG', 'price' => 319.00, 'weight' => 990, 'img' => 'pellets-woodstock-premium-66-sacos.png'],
            ['slug' => 'pellets-sunfire-nf-70-sacos', 'name' => 'Palete de Pellets SUNFIRE NF – 70 Sacos de 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 268.00, 'weight' => 999, 'img' => 'pellets-sunfire-nf-70-sacos.jpg'],
            ['slug' => 'pellets-natural-energie-premium-65-sacos', 'name' => 'Pellets de Resinosas Natural Energie Premium – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 248.99, 'weight' => 975, 'img' => 'pellets-natural-energie-premium-65-sacos.webp'],
            ['slug' => 'pellets-vanroje-premium-65x15kg', 'name' => 'Pellets de Madeira VanRoje Premium DIN Plus / EN Plus – Palete 65 × 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 202.99, 'weight' => 975, 'img' => 'pellets-vanroje-premium-65x15kg.webp'],
            ['slug' => 'pellets-naturkraft-premium-990kg', 'name' => 'Pellets de Madeira Naturkraft Premium DIN Plus / ENplus – Palete 990 kg', 'badge' => 'PALETE · 990 KG', 'price' => 243.99, 'weight' => 990, 'img' => 'pellets-naturkraft-premium-990kg.webp'],
            ['slug' => 'pellets-valboval-din-plus-65-sacos', 'name' => 'Pellets de Madeira Valboval DIN Plus – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 299.99, 'weight' => 975, 'img' => 'pellets-valboval-din-plus-65-sacos.webp'],
            ['slug' => 'pellets-premium-gold-en-plus-a1-975kg', 'name' => 'Pellets de Madeira Premium Gold EN Plus A1 – Palete 975 kg', 'badge' => 'PALETE · 975 KG', 'price' => 258.99, 'weight' => 975, 'img' => 'pellets-premium-gold-en-plus-a1-975kg.webp'],
            ['slug' => 'pellets-arapellet-en-plus-a1-63-sacos', 'name' => 'Pellets de Madeira Arapellet EN Plus A1 – Palete 63 Sacos de 15 kg', 'badge' => 'PALETE · 945 KG', 'price' => 191.99, 'weight' => 945, 'img' => 'pellets-arapellet-en-plus-a1-63-sacos.webp'],
            ['slug' => 'pellets-biosyl-premium-5-0-72-sacos', 'name' => 'Pellets de Madeira BIOSYL Premium 5.0 – Palete 72 Sacos de 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 341.99, 'weight' => 999, 'img' => 'pellets-biosyl-premium-5-0-72-sacos.webp'],
            ['slug' => 'pellets-sunpower-tripla-certificacao-65-sacos', 'name' => 'Pellets SUNPOWER com Tripla Certificação – Palete 65 Sacos', 'badge' => 'PALETE · 975 KG', 'price' => 173.99, 'weight' => 975, 'img' => 'pellets-sunpower-tripla-certificacao-65-sacos.webp'],
            ['slug' => 'pellets-badger-premium-65x15kg', 'name' => 'Pellets de Madeira Badger Premium DIN Plus / EN Plus A1 – Palete 65 × 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 146.99, 'weight' => 975, 'img' => 'pellets-badger-premium-65x15kg.webp'],
            ['slug' => 'pellets-woodstock-premium-nf-dinplus-72-sacos', 'name' => 'Pellets de Madeira Woodstock® Premium NF DINplus – Palete 72 Sacos de 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 192.99, 'weight' => 999, 'img' => 'pellets-woodstock-premium-nf-dinplus-72-sacos.webp'],
            ['slug' => 'pellets-coniferas-premium-70-sacos', 'name' => 'Pellets de Madeira de Coníferas Premium – Palete 70 Sacos de 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 341.99, 'weight' => 999, 'img' => 'pellets-coniferas-premium-70-sacos.jpg'],
            ['slug' => 'pellets-din-plus-resinosas-65-sacos', 'name' => 'Pellets de Madeira DIN Plus 100 % Resinosas – Palete 65 Sacos de 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 179.99, 'weight' => 975, 'img' => 'pellets-din-plus-resinosas-65-sacos.jpg'],
            ['slug' => 'pellets-witte-6mm-en-plus-a1-24x15kg', 'name' => 'Palete de Pellets de Madeira Witte 6 mm EN Plus A1 – 24 × 15 kg', 'badge' => 'PALETE · 360 KG', 'price' => 279.99, 'weight' => 360, 'img' => 'pellets-witte-6mm-en-plus-a1-24x15kg.jpg'],
            ['slug' => 'pellets-stark-premium-din-plus-84x15kg', 'name' => 'Pellets Stark Premium de Resinosas DIN Plus – Palete 84 × 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 301.99, 'weight' => 999, 'img' => 'pellets-stark-premium-din-plus-84x15kg.jpg'],
            ['slug' => 'pellets-hit-holz-premium-66-sacos', 'name' => 'Palete de Pellets Hit Holz Premium de Resinosas EN Plus A1 – 66 Sacos', 'badge' => 'PALETE · 990 KG', 'price' => 343.99, 'weight' => 990, 'img' => 'pellets-hit-holz-premium-66-sacos.jpg'],
            ['slug' => 'pellets-bio-pellets-en-plus-a1-78-sacos', 'name' => 'Palete de Bio Pellets de Resinosas EN Plus A1 – 78 Sacos de 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 373.99, 'weight' => 999, 'img' => 'pellets-bio-pellets-en-plus-a1-78-sacos.png'],
            ['slug' => 'pellets-brazeco-premium-65x15kg', 'name' => 'Pellets de Madeira Brazeco PREMIUM DIN+ / EN+ A1 – Palete 65 × 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 267.99, 'weight' => 975, 'img' => 'pellets-brazeco-premium-65x15kg.webp'],
            ['slug' => 'pellets-premium-66-sacos-15kg', 'name' => 'Pellets de Madeira Premium – Palete 66 Sacos de 15 kg', 'badge' => 'PALETE · 990 KG', 'price' => 223.89, 'weight' => 990, 'img' => 'pellets-premium-66-sacos-15kg.jpg'],
            ['slug' => 'pellets-excellent-din-plus-65x15kg', 'name' => 'Pellets de Madeira Excellent DIN Plus / EN Plus A1 – Palete 65 × 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 211.98, 'weight' => 975, 'img' => 'pellets-excellent-din-plus-65x15kg.jpg'],
            ['slug' => 'pellets-olimp-6mm-enplus-a1-65x15kg', 'name' => 'Pellets de Madeira Olimp 6 mm ENplus A1 – Palete 65 × 15 kg', 'badge' => 'PALETE · 975 KG', 'price' => 196.69, 'weight' => 975, 'img' => 'pellets-olimp-6mm-enplus-a1-65x15kg.jpg'],
            ['slug' => 'pellets-b-pellet-en-a1-72x15kg', 'name' => 'Palete de Pellets de Resinosas B.PELLET EN+A1, 72 × 15 kg', 'badge' => 'PALETE · 999 KG', 'price' => 302.99, 'weight' => 999, 'img' => 'pellets-b-pellet-en-a1-72x15kg.jpg'],
        ];

        foreach ($items as $idx => $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'badge_text' => $item['badge'],
                    'short_description' => 'Pellets de madeira 100 % resinosas certificados ENplus A1 / DINplus, sacos de 15 kg.',
                    'description' => 'Pellets de elevado poder calorífico e baixíssimo teor de cinzas, entregues em palete em Portugal continental.',
                    'is_active' => true,
                    'allow_quote_request' => true,
                    'sort_order' => $idx + 1,
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'path' => 'images/lobolenha/pellets/'.$item['img'],
                    'alt_text' => $item['name'],
                    'sort_order' => 1,
                ]
            );

            $sku = 'PEL-'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);
            $variant = ProductVariant::updateOrCreate(
                ['sku' => $sku],
                [
                    'product_id' => $product->id,
                    'label' => '1 palete',
                    'price' => $item['price'],
                    'weight_kg' => $item['weight'],
                    'packaging' => 'Palete de sacos de 15 kg',
                    'pallet_count' => 1,
                    'stock_quantity' => 30,
                    'is_default' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            foreach ([
                'madeira' => '100 % Resinosas',
                'diametro' => '6 mm',
                'humidade' => '< 10 %',
                'poder_calorifico' => '4,8 kWh/kg',
                'certificacao' => 'ENplus A1 / DINplus',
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

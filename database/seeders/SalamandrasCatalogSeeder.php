<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\VariantAttributeValue;
use Illuminate\Database\Seeder;

class SalamandrasCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $cats = Category::whereIn('slug', [
            'salamandras-a-lenha',
            'salamandras-a-pellets',
            'salamandras-hidro',
        ])->pluck('id', 'slug');

        $attributes = ProductAttribute::pluck('id', 'code');

        // Remove old placeholder slug if present
        Product::where('slug', 'salamandra-nera-13kw')->delete();

        $items = [
            // --- 4 Homepage Featured Salamandras (sort_order 1..4) ---
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-belleza-smile-5-5kw', 'name' => 'Salamandra a Pellets BELLEZA SMILE 5,5 kW Preta, Compacta, Comando por Smartphone', 'short' => '5,5 kW · controlo por smartphone', 'badge' => 'PALETE · 120 KG', 'price' => 780.00, 'weight' => 120, 'power' => '5,5 kW', 'img' => 'salamandra-pellets-belleza-smile-5-5kw.png', 'order' => 1],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-mista-invicta-carolo-mix-6-5kw', 'name' => 'Salamandra Mista INVICTA CAROLO MIX Lenha e Pellets, 6,5 kW, Ferro Fundido Francês', 'short' => '6,5 kW · lenha e pellets', 'badge' => 'PALETE · 120 KG', 'price' => 1058.00, 'weight' => 120, 'power' => '6,5 kW', 'img' => 'salamandra-mista-invicta-carolo-mix-6-5kw.png', 'order' => 2],
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-emaflam-reva-9kw-wifi', 'name' => 'Salamandra a Pellets EMAFLAM REVA 9 kW Estanque, Wi-Fi Incluído, Preta', 'short' => '9 kW · Wi-Fi incluído', 'badge' => 'PALETE · 120 KG', 'price' => 1198.00, 'weight' => 120, 'power' => '9 kW', 'img' => 'salamandra-pellets-emaflam-reva-9kw-wifi.png', 'order' => 3],
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-belleza-veronica-15kw', 'name' => 'Salamandra a Pellets BELLEZA VERONICA 15 kW Branca – Económica e Programável', 'short' => '15 kW · programável', 'badge' => 'PALETE · 120 KG', 'price' => 998.00, 'weight' => 120, 'power' => '15 kW', 'img' => 'salamandra-pellets-belleza-veronica-15kw.png', 'order' => 4],

            // --- Salamandras a Lenha ---
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nera-13kw-plamen', 'name' => 'Salamandra a Lenha Nera 13 kW – Plamen', 'short' => '13 kW · Salamandra a lenha Plamen', 'badge' => 'PALETE · 160 KG', 'price' => 1230.00, 'weight' => 160, 'power' => '13 kW', 'img' => 'salamandra-lenha-nera-13kw-plamen.jpg', 'order' => 5],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-tqh-13-8kw', 'name' => 'Salamandra a Lenha Nestor Martin TQH 13 8 kW Rotativa, Woodbox®', 'badge' => 'PALETE · 160 KG', 'price' => 4990.00, 'weight' => 160, 'power' => '8 kW', 'img' => 'salamandra-lenha-nestor-martin-tqh-13-8kw.png', 'order' => 6],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-tqh-33-9kw', 'name' => 'Salamandra a Lenha Nestor Martin TQH 33 9 kW – Potente e Elegante', 'badge' => 'PALETE · 160 KG', 'price' => 5490.00, 'weight' => 160, 'power' => '9 kW', 'img' => 'salamandra-lenha-nestor-martin-tqh-33-9kw.png', 'order' => 7],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-mq-33-9kw', 'name' => 'Salamandra a Lenha NESTOR MARTIN MQ 33 9 kW em Ferro Fundido, Vidro Limpo', 'badge' => 'PALETE · 160 KG', 'price' => 5490.00, 'weight' => 160, 'power' => '9 kW', 'img' => 'salamandra-lenha-nestor-martin-mq-33-9kw.png', 'order' => 8],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-117-ecoplus-6kw', 'name' => 'Salamandra a Lenha HARK 117 ECOplus 6 kW com Acumuladores de Calor', 'badge' => 'PALETE · 160 KG', 'price' => 4490.00, 'weight' => 160, 'power' => '6 kW', 'img' => 'salamandra-lenha-hark-117-ecoplus-6kw.png', 'order' => 9],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-palazzetti-asia-9kw', 'name' => 'Salamandra a Lenha Palazzetti ASIA 9 kW com Ventilação Frontal de Ar Quente', 'badge' => 'PALETE · 160 KG', 'price' => 3990.00, 'weight' => 160, 'power' => '9 kW', 'img' => 'salamandra-lenha-palazzetti-asia-9kw.png', 'order' => 10],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-chazelles-soulor-7-4kw', 'name' => 'Salamandra a Lenha Chazelles SOULOR 7,4 kW em Pedra-Sabão', 'badge' => 'PALETE · 160 KG', 'price' => 4490.00, 'weight' => 160, 'power' => '7,4 kW', 'img' => 'salamandra-lenha-chazelles-soulor-7-4kw.png', 'order' => 11],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-palazzetti-nicole-8kw', 'name' => 'Salamandra a Lenha Palazzetti NICOLE 8 kW em Pedra-Sabão, com Lenheiro Fechado', 'badge' => 'PALETE · 160 KG', 'price' => 2990.00, 'weight' => 160, 'power' => '8 kW', 'img' => 'salamandra-lenha-palazzetti-nicole-8kw.png', 'order' => 12],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-44-gte-ecoplus-8kw-moderna', 'name' => 'Salamandra a Lenha Hark 44 GTE ECOplus 8 kW – Eficiente, Ecológica e Moderna', 'badge' => 'PALETE · 160 KG', 'price' => 3990.00, 'weight' => 160, 'power' => '8 kW', 'img' => 'salamandra-lenha-hark-44-gte-ecoplus-8kw-moderna.png', 'order' => 13],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-roma-ecoplus-7kw-forno', 'name' => 'Salamandra a Lenha Hark Roma ECOplus 7 kW com Forno, em Pedra-Sabão', 'badge' => 'PALETE · 160 KG', 'price' => 3990.00, 'weight' => 160, 'power' => '7 kW', 'img' => 'salamandra-lenha-hark-roma-ecoplus-7kw-forno.png', 'order' => 14],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-44-5-1-gte-9kw', 'name' => 'Salamandra a Lenha Hark ECOplus 44-5.1 GTE 9 kW – Ecológica e Eficiente', 'badge' => 'PALETE · 160 KG', 'price' => 4290.00, 'weight' => 160, 'power' => '9 kW', 'img' => 'salamandra-lenha-hark-44-5-1-gte-9kw.png', 'order' => 15],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-harmony-iii-12kw', 'name' => 'Salamandra a Lenha Nestor Martin Harmony III 12 kW – Potente e Elegante', 'badge' => 'PALETE · 160 KG', 'price' => 2990.00, 'weight' => 160, 'power' => '12 kW', 'img' => 'salamandra-lenha-nestor-martin-harmony-iii-12kw.png', 'order' => 16],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-44-gte-ecoplus-8kw', 'name' => 'Salamandra a Lenha Hark 44 GTE ECOplus 8 kW – Vencedora de Testes', 'badge' => 'PALETE · 160 KG', 'price' => 3990.00, 'weight' => 160, 'power' => '8 kW', 'img' => 'salamandra-lenha-hark-44-gte-ecoplus-8kw.png', 'order' => 17],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-stanford-12kw', 'name' => 'Salamandra a Lenha Nestor Martin Stanford 12 kW – Potente e Elegante', 'badge' => 'PALETE · 160 KG', 'price' => 4590.00, 'weight' => 160, 'power' => '12 kW', 'img' => 'salamandra-lenha-nestor-martin-stanford-12kw.png', 'order' => 18],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-stanford9-9kw', 'name' => 'Salamandra a Lenha Nestor Martin STANFORD9+ 9 kW em Ferro Fundido, Vidro Limpo', 'badge' => 'PALETE · 160 KG', 'price' => 3990.00, 'weight' => 160, 'power' => '9 kW', 'img' => 'salamandra-lenha-nestor-martin-stanford9-9kw.png', 'order' => 19],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-110-ecoplus-6kw', 'name' => 'Salamandra a Lenha Hark 110 ECOplus 6 kW Redonda, Vidro Panorâmico', 'badge' => 'PALETE · 160 KG', 'price' => 3990.00, 'weight' => 160, 'power' => '6 kW', 'img' => 'salamandra-lenha-hark-110-ecoplus-6kw.png', 'order' => 20],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-nestor-martin-harmony-i-9kw', 'name' => 'Salamandra a Lenha NESTOR MARTIN Harmony I 9 kW em Ferro Fundido, Vidro Limpo', 'badge' => 'PALETE · 160 KG', 'price' => 3190.00, 'weight' => 160, 'power' => '9 kW', 'img' => 'salamandra-lenha-nestor-martin-harmony-i-9kw.png', 'order' => 21],
            ['cat' => 'salamandras-a-lenha', 'slug' => 'salamandra-lenha-hark-130-ecoplus-6kw', 'name' => 'Salamandra a Lenha Hark 130 ECOplus 6 kW – Compacta e Muito Eficiente', 'badge' => 'PALETE · 160 KG', 'price' => 2990.00, 'weight' => 160, 'power' => '6 kW', 'img' => 'salamandra-lenha-hark-130-ecoplus-6kw.png', 'order' => 22],

            // --- Salamandras a Pellets ---
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-palazzetti-air-style-9kw', 'name' => 'Salamandra a Pellets Palazzetti Ecofire Air Style 9 kW em Pedra-Sabão', 'badge' => 'PALETE · 120 KG', 'price' => 3490.00, 'weight' => 120, 'power' => '9 kW', 'img' => 'salamandra-pellets-palazzetti-air-style-9kw.png', 'order' => 23],
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-palazzetti-melita-6-8kw', 'name' => 'Salamandra a Pellets Palazzetti MELITA 6–8 kW em Aço', 'badge' => 'PALETE · 120 KG', 'price' => 2490.00, 'weight' => 120, 'power' => '6–8 kW', 'img' => 'salamandra-pellets-palazzetti-melita-6-8kw.png', 'order' => 24],
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-palazzetti-milu-8kw', 'name' => 'Salamandra a Pellets Palazzetti Ecofire MILU 8 kW – Silenciosa e Eficaz', 'badge' => 'PALETE · 120 KG', 'price' => 2290.00, 'weight' => 120, 'power' => '8 kW', 'img' => 'salamandra-pellets-palazzetti-milu-8kw.png', 'order' => 25],
            ['cat' => 'salamandras-a-pellets', 'slug' => 'salamandra-pellets-palazzetti-emily-6-9kw', 'name' => 'Salamandra a Pellets Palazzetti Ecofire EMILY 6/9 kW – Eficaz e Moderna', 'badge' => 'PALETE · 120 KG', 'price' => 3290.00, 'weight' => 120, 'power' => '6/9 kW', 'img' => 'salamandra-pellets-palazzetti-emily-6-9kw.png', 'order' => 26],

            // --- Salamandras Hidro ---
            ['cat' => 'salamandras-hidro', 'slug' => 'salamandra-pellets-hidro-palazzetti-jackie-tc-idro', 'name' => 'Salamandra a Pellets Hidro Palazzetti JACKIE TC IDRO em Aço, Alto Rendimento', 'badge' => 'PALETE · 250 KG', 'price' => 7590.00, 'from' => true, 'alt_price' => 8490.00, 'weight' => 250, 'power' => '9–26 kW', 'img' => 'salamandra-pellets-hidro-palazzetti-jackie-tc-idro.png', 'order' => 27],
            ['cat' => 'salamandras-hidro', 'slug' => 'salamandra-pellets-hidro-palazzetti-martina-idro-lux', 'name' => 'Salamandra a Pellets Hidro Palazzetti Martina IDRO Lux 10/15 kW em Aço', 'badge' => 'PALETE · 250 KG', 'price' => 4590.00, 'weight' => 250, 'power' => '10/15 kW', 'img' => 'salamandra-pellets-hidro-palazzetti-martina-idro-lux.png', 'order' => 28],
            ['cat' => 'salamandras-hidro', 'slug' => 'salamandra-pellets-hidro-palazzetti-mirella-idro', 'name' => 'Salamandra a Pellets Hidro Palazzetti MIRELLA IDRO 10/15 kW em Aço, Compacta', 'badge' => 'PALETE · 250 KG', 'price' => 4290.00, 'weight' => 250, 'power' => '10/15 kW', 'img' => 'salamandra-pellets-hidro-palazzetti-mirella-idro.png', 'order' => 29],
            ['cat' => 'salamandras-hidro', 'slug' => 'salamandra-lenha-hidro-hark-88-ww-gt-ecoplus-14kw', 'name' => 'Salamandra a Lenha Hidro HARK 88 WW GT ECOplus 14 kW', 'badge' => 'PALETE · 250 KG', 'price' => 6290.00, 'weight' => 250, 'power' => '14 kW', 'img' => 'salamandra-lenha-hidro-hark-88-ww-gt-ecoplus-14kw.png', 'order' => 30],
        ];

        foreach ($items as $idx => $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $cats[$item['cat']],
                    'name' => $item['name'],
                    'badge_text' => $item['badge'],
                    'short_description' => $item['short'] ?? ($item['power'].' · entrega em palete protegida'),
                    'description' => $item['short'] ?? ('Equipamento de aquecimento de alta eficiência ('.$item['power'].'), entregue em palete em Portugal continental.'),
                    'is_active' => true,
                    'allow_quote_request' => true,
                    'sort_order' => $item['order'],
                ]
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'path' => 'images/lobolenha/salamandras/'.$item['img'],
                    'alt_text' => $item['name'],
                    'sort_order' => 1,
                ]
            );

            if ($product->variants()->exists()) {
                continue;
            }

            $skuBase = 'SAL-'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);
            $variants = [
                ['sku' => "{$skuBase}-STD", 'label' => $item['power'], 'price' => $item['price'], 'is_default' => true],
            ];
            if (! empty($item['from']) && ! empty($item['alt_price'])) {
                $variants[] = [
                    'sku' => "{$skuBase}-PRO",
                    'label' => 'Versão superior',
                    'price' => $item['alt_price'],
                    'is_default' => false,
                ];
            }

            foreach ($variants as $vIdx => $v) {
                $variant = ProductVariant::updateOrCreate(
                    ['sku' => $v['sku']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'price' => $v['price'],
                        'weight_kg' => $item['weight'],
                        'packaging' => 'Palete protegida',
                        'pallet_count' => 1,
                        'stock_quantity' => 8,
                        'is_default' => $v['is_default'],
                        'is_active' => true,
                        'sort_order' => $vIdx + 1,
                    ]
                );

                if (isset($attributes['potencia'])) {
                    VariantAttributeValue::updateOrCreate(
                        ['product_variant_id' => $variant->id, 'product_attribute_id' => $attributes['potencia']],
                        ['value' => $item['power']]
                    );
                }
            }
        }
    }
}

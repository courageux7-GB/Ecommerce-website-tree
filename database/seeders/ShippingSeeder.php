<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingSeeder extends Seeder
{
    public function run(): void
    {
        $zone = ShippingZone::updateOrCreate(
            ['code' => 'pt-continental'],
            [
                'name' => 'Portugal Continental',
                'country_codes' => ['PT'],
                'postal_code_prefixes' => null,
                'excluded_districts' => [], // Configurable in back-office (e.g. ["Açores", "Madeira"])
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $method = ShippingMethod::updateOrCreate(
            ['code' => 'express-palete'],
            [
                'name' => 'Entrega em Palete (Express)',
                'carrier_name' => 'Transporte em Palete',
                'estimated_delivery_label' => '2 a 5 dias úteis',
                'description' => 'Entrega à porta em palete com camião de plataforma elevatória.',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ShippingRate::updateOrCreate(
            [
                'shipping_zone_id' => $zone->id,
                'shipping_method_id' => $method->id,
                'calculation_type' => 'flat',
            ],
            [
                'min_value' => 0,
                'max_value' => null,
                'price' => 30.99,
                'free_shipping_threshold' => null,
                'is_active' => true,
            ]
        );
    }
}

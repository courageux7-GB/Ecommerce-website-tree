<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SettingsAndContentSeeder::class,
            ShippingSeeder::class,
            CatalogSeeder::class,
            LenhaCatalogSeeder::class,
            BriquetesCatalogSeeder::class,
            PelletsCatalogSeeder::class,
            SalamandrasCatalogSeeder::class,
            CaldeirasAcessoriosCatalogSeeder::class,
            ApplyPriceReductionSeeder::class,
        ]);
    }
}

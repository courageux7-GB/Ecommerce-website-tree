<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'dashboard.view',
            // Catalog
            'categories.view', 'categories.manage',
            'products.view', 'products.manage',
            'variants.manage',
            'attributes.manage',
            'stocks.view', 'stocks.manage',
            // Orders & Payments & Shipping
            'orders.view', 'orders.manage', 'orders.resend_bank_details',
            'payments.view', 'payments.confirm', 'payments.refund',
            'shipping.view', 'shipping.manage',
            'shipments.manage',
            // Customers & Quotes
            'customers.view', 'customers.manage',
            'quotes.view', 'quotes.manage',
            // Marketing & Content
            'promotions.manage',
            'banners.manage',
            'pages.manage',
            'menus.manage',
            'newsletter.view', 'newsletter.manage',
            'contact.view', 'contact.manage',
            // Administration
            'settings.manage',
            'users.manage',
            'roles.manage',
            'activity_logs.view',
        ];

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        $roleMap = [
            'super_admin' => $permissions,
            'admin' => array_values(array_diff($permissions, ['roles.manage', 'users.manage'])),
            'catalog_manager' => [
                'dashboard.view',
                'categories.view', 'categories.manage',
                'products.view', 'products.manage',
                'variants.manage',
                'attributes.manage',
                'stocks.view', 'stocks.manage',
            ],
            'order_manager' => [
                'dashboard.view',
                'orders.view', 'orders.manage', 'orders.resend_bank_details',
                'payments.view', 'payments.confirm',
                'shipping.view', 'shipments.manage',
                'customers.view',
            ],
            'sales_manager' => [
                'dashboard.view',
                'quotes.view', 'quotes.manage',
                'customers.view', 'customers.manage',
            ],
            'customer_support' => [
                'dashboard.view',
                'orders.view', 'orders.resend_bank_details',
                'payments.view',
                'quotes.view', 'quotes.manage',
                'customers.view', 'customers.manage',
                'contact.view', 'contact.manage',
                'newsletter.view',
            ],
            'content_manager' => [
                'dashboard.view',
                'banners.manage',
                'pages.manage',
                'menus.manage',
                'newsletter.view', 'newsletter.manage',
                'contact.view', 'contact.manage',
            ],
        ];

        foreach ($roleMap as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }

        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@lobolenha.pt'],
            [
                'name' => 'Administrador Lobo Lenha',
                'password' => Hash::make('password'),
                'phone' => '+351 912 254 582',
                'company_name' => 'António Lobo & Lobo, Lda',
                'nif' => '503367770',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->syncRoles(['super_admin']);

        $supportAgent = User::firstOrCreate(
            ['email' => 'suporte@marioefelix.pt'],
            [
                'name' => 'Agente Apoio ao Cliente',
                'password' => Hash::make('password'),
                'phone' => '+351 912 254 582',
                'company_name' => 'Mário & Félix – Comércio de Madeiras, Lda.',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $supportAgent->syncRoles(['customer_support']);

        User::firstOrCreate(
            ['email' => 'cliente@lobolenha.pt'],
            [
                'name' => 'João Silva',
                'password' => Hash::make('password'),
                'phone' => '+351 912 345 678',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}

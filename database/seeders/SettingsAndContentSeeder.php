<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsAndContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['group' => 'company', 'key' => 'company_name', 'value' => 'Mário & Félix – Comércio de Madeiras, Lda.', 'type' => 'string'],
            ['group' => 'company', 'key' => 'company_address', 'value' => 'Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal', 'type' => 'string'],
            ['group' => 'company', 'key' => 'company_nipc', 'value' => '509697232', 'type' => 'string'],
            ['group' => 'company', 'key' => 'company_cae', 'value' => '46731 – Comércio por grosso de madeira em bruto e de produtos derivados', 'type' => 'string'],
            ['group' => 'company', 'key' => 'company_email', 'value' => 'infomariofelix@gmail.com', 'type' => 'string'],
            ['group' => 'company', 'key' => 'company_phone', 'value' => '+351 912 254 582', 'type' => 'string'],
            ['group' => 'store', 'key' => 'announcement_bar_text', 'value' => 'Entrega em palete em Portugal continental', 'type' => 'string'],
            ['group' => 'store', 'key' => 'announcement_bar_url', 'value' => '/collections/all', 'type' => 'string'],
            ['group' => 'store', 'key' => 'currency', 'value' => 'EUR', 'type' => 'string'],
            ['group' => 'tax', 'key' => 'default_tax_rate', 'value' => '23.00', 'type' => 'decimal'],
            ['group' => 'tax', 'key' => 'prices_include_tax', 'value' => 'true', 'type' => 'boolean'],
            ['group' => 'payment', 'key' => 'bank_transfer_enabled', 'value' => 'true', 'type' => 'boolean'],
            ['group' => 'payment', 'key' => 'bank_transfer_beneficiary', 'value' => 'Mário & Félix – Comércio de Madeiras, Lda.', 'type' => 'string'],
            ['group' => 'payment', 'key' => 'bank_transfer_iban', 'value' => 'PT50 0000 0000 0000 0000 0000 0', 'type' => 'string'],
            ['group' => 'payment', 'key' => 'bank_transfer_bic', 'value' => 'BCOMPTPL', 'type' => 'string'],
            ['group' => 'payment', 'key' => 'bank_transfer_instructions', 'value' => 'Indique a referência da sua encomenda na descrição da transferência. A encomenda será processada após confirmação da receção do pagamento.', 'type' => 'string'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }

        // Banners
        $banners = [
            [
                'placement' => 'home_hero',
                'badge_text' => 'Stock de inverno',
                'title' => 'Lenha à palete, preço direto.',
                'subtitle' => 'Faia, carvalho, briquetes de dia e de noite. Entregue em sua casa.',
                'cta_label' => 'Ver paletes',
                'cta_url' => '/collections/all',
                'image_path' => 'images/lobolenha/home/hero-lenha.jpg',
                'theme' => 'dark',
                'sort_order' => 1,
            ],
            [
                'placement' => 'home_promo_top',
                'title' => 'Briquetes de noite',
                'subtitle' => 'Palete EO2 de longa duração',
                'cta_url' => '/products/palete-briquetes-noite-eo2',
                'image_path' => 'images/lobolenha/home/promo-briquetes-noite.jpg',
                'highlight_price' => 371.70,
                'theme' => 'light',
                'sort_order' => 1,
            ],
            [
                'placement' => 'home_promo_bottom',
                'title' => 'Salamandra Nera 13 kW',
                'subtitle' => 'Salamandra a lenha Plamen',
                'cta_url' => '/products/salamandra-nera-13kw',
                'image_path' => 'images/lobolenha/home/promo-salamandra-nera.jpg',
                'highlight_price' => 1134.70,
                'theme' => 'dark',
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['placement' => $banner['placement'], 'title' => $banner['title']],
                $banner
            );
        }

        // Legal & informational pages (pt-PT — Mário & Félix)
        $pages = [
            [
                'slug' => 'termos-e-condicoes',
                'title' => 'Termos e Condições',
                'content' => '<p>As presentes condições gerais regulam a venda online realizada por <strong>Mário &amp; Félix – Comércio de Madeiras, Lda.</strong> (Sociedade por Quotas), NIPC <strong>509697232</strong>, com sede em Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal (CAE 46731).</p><p>Todos os preços apresentados incluem IVA à taxa legal em vigor em Portugal. As encomendas pagas por transferência bancária são processadas após confirmação da receção do pagamento.</p>',
            ],
            [
                'slug' => 'politica-de-privacidade',
                'title' => 'Política de Privacidade',
                'content' => '<p>A <strong>Mário &amp; Félix – Comércio de Madeiras, Lda.</strong> (NIPC 509697232) trata os dados pessoais dos clientes em estrito cumprimento do Regulamento Geral sobre a Proteção de Dados (RGPD) e da legislação portuguesa aplicável.</p><p>Os dados recolhidos destinam-se exclusivamente à gestão de encomendas, faturação, entregas e apoio ao cliente.</p>',
            ],
            [
                'slug' => 'devolucoes-e-reembolsos',
                'title' => 'Devoluções e Reembolsos',
                'content' => '<p>Nos termos da legislação portuguesa e europeia de comércio à distância, o consumidor dispõe de <strong>14 dias</strong> a contar da receção da encomenda para exercer o direito de livre resolução, com reembolso integral após verificação do estado dos artigos devolvidos.</p>',
            ],
            [
                'slug' => 'politica-de-envio',
                'title' => 'Política de Envio',
                'content' => '<p>As entregas são efetuadas em palete em todo o Portugal continental a partir das nossas instalações em Palmela (Setúbal), com tarifa de envio apresentada de forma transparente antes da confirmação da encomenda.</p>',
            ],
            [
                'slug' => 'aviso-legal',
                'title' => 'Aviso Legal',
                'content' => '<p><strong>Mário &amp; Félix – Comércio de Madeiras, Lda.</strong><br>Forma jurídica: Sociedade por Quotas (Lda.)<br>NIF / NIPC: 509697232 (IVA intracomunitário: PT509697232)<br>Sede social: Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal<br>Telefone: +351 912 254 582 · E-mail: infomariofelix@gmail.com<br>CAE: 46731 – Comércio por grosso de madeira em bruto e de produtos derivados</p>',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], array_merge($page, ['is_published' => true]));
        }

        // Main Navigation Menu
        $headerMenu = Menu::firstOrCreate(['location' => 'header'], ['name' => 'Menu Principal']);
        if ($headerMenu->items()->count() === 0) {
            $topItems = [
                ['label' => 'Início', 'url' => '/', 'sort_order' => 1],
                ['label' => 'Lenha', 'url' => '/collections/lenha', 'sort_order' => 2],
                ['label' => 'Briquetes', 'url' => '/collections/briquetes', 'sort_order' => 3],
                ['label' => 'Pellets', 'url' => '/collections/pellets', 'sort_order' => 4],
                ['label' => 'Salamandras', 'url' => '/collections/salamandras', 'sort_order' => 5],
                ['label' => 'Caldeiras', 'url' => '/collections/caldeiras-a-pellets', 'sort_order' => 6],
                ['label' => 'Acessórios', 'url' => '/collections/acessorios', 'sort_order' => 7],
                ['label' => 'Orçamento', 'url' => '/orcamento', 'sort_order' => 8],
                ['label' => 'Contacto', 'url' => '/contacto', 'sort_order' => 9],
            ];

            foreach ($topItems as $item) {
                $created = MenuItem::create(array_merge($item, ['menu_id' => $headerMenu->id]));
                if ($item['label'] === 'Salamandras') {
                    foreach ([
                        ['label' => 'Salamandras a lenha', 'url' => '/collections/salamandras-a-lenha', 'sort_order' => 1],
                        ['label' => 'Salamandras a pellets', 'url' => '/collections/salamandras-a-pellets', 'sort_order' => 2],
                        ['label' => 'Salamandras hidro', 'url' => '/collections/salamandras-hidro', 'sort_order' => 3],
                    ] as $sub) {
                        MenuItem::create(array_merge($sub, [
                            'menu_id' => $headerMenu->id,
                            'parent_id' => $created->id,
                        ]));
                    }
                }
            }
        }
    }
}

<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleMerchantFeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_google_merchant_xml_feed_is_valid_and_contains_required_attributes(): void
    {
        $response = $this->get('/feeds/google-merchant.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);

        $items = $xml->channel->item;
        $this->assertGreaterThanOrEqual(100, count($items));

        $first = $items[0]->children('http://base.google.com/ns/1.0');
        $this->assertNotEmpty((string) $first->id);
        $this->assertNotEmpty((string) $first->title);
        $this->assertNotEmpty((string) $first->image_link);
        $this->assertMatchesRegularExpression('/^\d+\.\d{2} EUR$/', (string) $first->price);
        $this->assertEmpty((string) $first->sale_price);
        $this->assertContains((string) $first->availability, ['in_stock', 'out_of_stock']);
        $this->assertSame('new', (string) $first->condition);
        $this->assertSame('PT', (string) $first->shipping->country);
    }

    public function test_product_page_includes_schema_org_json_ld_for_merchant_center(): void
    {
        $response = $this->get('/products/palete-lenha-betula-25cm');

        $response->assertOk();
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"priceCurrency":"EUR"', false);
        $response->assertSee('https://schema.org/InStock', false);
    }

    public function test_xml_sitemap_renders_valid_urls(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('/collections/lenha', false);
        $response->assertSee('/pages/devolucoes-e-reembolsos', false);
    }
}

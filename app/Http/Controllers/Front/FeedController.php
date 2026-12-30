<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Services\Feed\GoogleMerchantFeedService;
use Illuminate\Http\Response;
use XMLWriter;

class FeedController extends Controller
{
    public function googleMerchant(GoogleMerchantFeedService $feedService): Response
    {
        return response($feedService->generateXml(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    public function sitemap(): Response
    {
        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->setIndent(true);

        $xml->startElement('urlset');
        $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        $addUrl = function (string $loc, ?string $lastmod = null, string $priority = '0.7') use ($xml): void {
            $xml->startElement('url');
            $xml->writeElement('loc', $loc);
            if ($lastmod) {
                $xml->writeElement('lastmod', $lastmod);
            }
            $xml->writeElement('priority', $priority);
            $xml->endElement();
        };

        $addUrl(route('home'), now()->toAtomString(), '1.0');
        $addUrl(route('collections.index'), null, '0.8');
        $addUrl(route('quote.create'), null, '0.7');
        $addUrl(route('contact.show'), null, '0.6');

        foreach (Category::where('is_active', true)->get() as $category) {
            $addUrl(route('collections.show', $category->slug), $category->updated_at?->toAtomString(), '0.8');
        }

        foreach (Product::where('is_active', true)->get() as $product) {
            $addUrl(route('products.show', $product->slug), $product->updated_at?->toAtomString(), '0.9');
        }

        foreach (Page::where('is_published', true)->get() as $page) {
            $addUrl(route('pages.show', $page->slug), $page->updated_at?->toAtomString(), '0.5');
        }

        $xml->endElement();
        $xml->endDocument();

        return response($xml->outputMemory(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}

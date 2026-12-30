<?php

namespace App\Services\Feed;

use App\Models\Category;
use App\Models\ProductVariant;
use App\Services\Shipping\ShippingCalculatorService;
use Illuminate\Support\Str;
use XMLWriter;

class GoogleMerchantFeedService
{
    public function __construct(
        private readonly ShippingCalculatorService $shippingCalculator,
    ) {}

    public function generateXml(): string
    {
        $shippingPrice = number_format($this->shippingCalculator->defaultFlatShippingPrice(), 2, '.', '');

        $variants = ProductVariant::query()
            ->with(['product.category.parent', 'product.primaryImage'])
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->orderBy('product_id')
            ->orderBy('sort_order')
            ->get();

        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->setIndent(true);

        $xml->startElement('rss');
        $xml->writeAttribute('version', '2.0');
        $xml->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');

        $xml->startElement('channel');
        $xml->writeElement('title', config('app.name', 'Mário & Félix'));
        $xml->writeElement('link', url('/'));
        $xml->writeElement('description', 'Mário & Félix – Comércio de Madeiras, Lda. — Lenha, briquetes, pellets, salamandras, caldeiras e acessórios em Portugal.');

        foreach ($variants as $variant) {
            $product = $variant->product;
            $category = $product->category;

            $title = $product->name;
            if ($product->activeVariants()->count() > 1 && $variant->label) {
                $title .= ' - '.$variant->label;
            }
            $title = Str::limit(trim($title), 150, '');

            $description = trim(strip_tags((string) ($product->description ?: $product->short_description ?: $product->name)));
            $description = Str::limit($description, 5000, '');

            $imageUrl = $this->resolveImageUrl($product);
            $availability = $variant->stock_quantity > 0 ? 'in_stock' : 'out_of_stock';
            $price = number_format((float) $variant->price, 2, '.', '').' EUR';

            $xml->startElement('item');
            $xml->writeElement('g:id', $variant->sku);
            $xml->writeElement('g:item_group_id', 'PROD-'.$product->id);
            $xml->writeElement('g:title', $title);
            $xml->writeElement('g:description', $description);
            $xml->writeElement('g:link', route('products.show', $product->slug));
            $xml->writeElement('g:image_link', $imageUrl);
            $xml->writeElement('g:availability', $availability);

            if ($variant->compare_at_price && (float) $variant->compare_at_price > (float) $variant->price) {
                $xml->writeElement('g:price', number_format((float) $variant->compare_at_price, 2, '.', '').' EUR');
                $xml->writeElement('g:sale_price', $price);
            } else {
                $xml->writeElement('g:price', $price);
            }

            $xml->writeElement('g:condition', 'new');
            $xml->writeElement('g:brand', $product->brand ?: 'Mário & Félix');
            $xml->writeElement('g:mpn', $variant->sku);
            $xml->writeElement('g:identifier_exists', 'no');
            $xml->writeElement('g:google_product_category', $this->resolveGoogleCategory($category));
            $xml->writeElement('g:product_type', $this->resolveProductType($category));

            if ((float) $variant->weight_kg > 0) {
                $xml->writeElement('g:shipping_weight', number_format((float) $variant->weight_kg, 2, '.', '').' kg');
            }

            $xml->startElement('g:shipping');
            $xml->writeElement('g:country', 'PT');
            $xml->writeElement('g:service', 'Entrega em Palete (Express)');
            $xml->writeElement('g:price', $shippingPrice.' EUR');
            $xml->endElement();

            $xml->endElement(); // item
        }

        $xml->endElement(); // channel
        $xml->endElement(); // rss
        $xml->endDocument();

        return $xml->outputMemory();
    }

    private function resolveImageUrl($product): string
    {
        if ($product->primaryImage) {
            $path = $product->primaryImage->path;

            return str_starts_with($path, 'images/') ? url($path) : url('storage/'.$path);
        }

        return url('images/lobolenha/home/hero-lenha.jpg');
    }

    private function resolveGoogleCategory(?Category $category): string
    {
        $slug = $category?->slug ?? '';

        return match (true) {
            str_contains($slug, 'salamandra'), str_contains($slug, 'caldeira') => 'Home & Garden > Household Appliances > Climate Control Appliances > Wood Stoves',
            str_contains($slug, 'acessorio') => 'Home & Garden > Fireplace & Wood Stove Accessories',
            default => 'Hardware > Fuel > Firewood',
        };
    }

    private function resolveProductType(?Category $category): string
    {
        if (! $category) {
            return 'Combustíveis';
        }

        if ($category->parent) {
            return $category->parent->name.' > '.$category->name;
        }

        return $category->name;
    }
}

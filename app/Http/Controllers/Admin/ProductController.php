<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Stock\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
    ) {}

    public function index(Request $request): View
    {
        $query = Product::query()->with(['category', 'variants', 'primaryImage']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('variants', fn ($vq) => $vq->where('sku', 'like', "%{$search}%"));
            });
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.form', [
            'product' => new Product(['brand' => 'Mário & Félix', 'is_active' => true, 'allow_quote_request' => true]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'brand' => ['nullable', 'string', 'max:120'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_bestseller' => ['nullable', 'boolean'],
            'sku' => ['required', 'string', 'max:80', 'unique:product_variants,sku'],
            'variant_label' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $product = DB::transaction(function () use ($request, $validated) {
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => ($validated['slug'] ?? null) ?: Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
                'brand' => ($validated['brand'] ?? null) ?: 'Mário & Félix',
                'badge_text' => $validated['badge_text'] ?? null,
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'is_bestseller' => (bool) ($validated['is_bestseller'] ?? false),
                'allow_quote_request' => true,
            ]);

            $product->variants()->create([
                'sku' => $validated['sku'],
                'label' => $validated['variant_label'],
                'price' => $validated['price'],
                'weight_kg' => $validated['weight_kg'] ?? 0,
                'stock_quantity' => $validated['stock_quantity'],
                'is_default' => true,
                'is_active' => true,
            ]);

            if ($request->hasFile('image')) {
                $this->saveUploadedPrimaryImage($product, $request->file('image'));
            }

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produto criado com sucesso.');
    }

    public function edit(Product $product): View
    {
        $product->load(['variants.stockMovements' => fn ($q) => $q->latest()->take(5), 'images']);
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:120'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_bestseller' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'brand' => ($validated['brand'] ?? null) ?: 'Mário & Félix',
            'badge_text' => $validated['badge_text'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'is_bestseller' => $request->boolean('is_bestseller'),
        ]);

        if ($request->hasFile('image')) {
            $this->saveUploadedPrimaryImage($product, $request->file('image'));
        }

        return back()->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produto arquivado.');
    }

    public function updateVariant(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'weight_kg' => ['required', 'numeric', 'min:0'],
            'stock_delta' => ['nullable', 'integer'],
            'stock_note' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $variant, $validated) {
            $variant->update([
                'label' => $validated['label'],
                'price' => $validated['price'],
                'compare_at_price' => ($validated['compare_at_price'] ?? null) !== null && $validated['compare_at_price'] !== '' ? $validated['compare_at_price'] : null,
                'weight_kg' => $validated['weight_kg'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $delta = (int) ($validated['stock_delta'] ?? 0);
            if ($delta !== 0) {
                $this->stockService->adjustStock(
                    variant: $variant,
                    delta: $delta,
                    type: $delta > 0 ? StockMovementType::Restock : StockMovementType::ManualAdjust,
                    userId: Auth::id(),
                    note: ($validated['stock_note'] ?? null) ?: 'Ajuste manual em back-office',
                );
            }
        });

        return back()->with('success', "Variante {$variant->sku} atualizada.");
    }

    private function saveUploadedPrimaryImage(Product $product, \Illuminate\Http\UploadedFile $file): void
    {
        $uploadDir = public_path('images/uploads');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $filename = Str::slug($product->name).'-'.Str::lower(Str::random(6)).'.'.$file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        $product->images()->update(['is_primary' => false]);
        $product->images()->create([
            'path' => 'images/uploads/'.$filename,
            'alt_text' => $product->name,
            'is_primary' => true,
            'sort_order' => 0,
        ]);
    }
}

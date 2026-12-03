<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsRecorder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, AnalyticsRecorder $analytics): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc'],
        ]);

        $productsQuery = Product::query()
            ->with('category')
            ->where('is_active', true);

        if (! empty($validated['q'])) {
            $term = $validated['q'];
            $productsQuery->where(function ($query) use ($term): void {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if (! empty($validated['category'])) {
            $productsQuery->whereHas('category', function ($query) use ($validated): void {
                $query->where('slug', $validated['category'])
                    ->where('is_active', true);
            });
        }

        if (isset($validated['min_price'])) {
            $productsQuery->where('price_cents', '>=', (int) round($validated['min_price'] * 100));
        }

        if (isset($validated['max_price'])) {
            $productsQuery->where('price_cents', '<=', (int) round($validated['max_price'] * 100));
        }

        match ($validated['sort'] ?? 'newest') {
            'price_asc' => $productsQuery->orderBy('price_cents')->orderBy('id'),
            'price_desc' => $productsQuery->orderByDesc('price_cents')->orderByDesc('id'),
            default => $productsQuery->latest('id'),
        };

        $analytics->record('catalog_viewed', properties: [
            'category' => $validated['category'] ?? null,
            'sort' => $validated['sort'] ?? 'newest',
            'has_search' => ! empty($validated['q']),
            'has_price_filter' => isset($validated['min_price']) || isset($validated['max_price']),
        ]);

        return view('catalog.index', [
            'products' => $productsQuery->paginate(12)->withQueryString(),
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'filters' => $validated,
        ]);
    }

    public function show(Product $product, AnalyticsRecorder $analytics): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');
        $analytics->record('product_viewed', $product);

        return view('catalog.show', compact('product'));
    }
}

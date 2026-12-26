<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    private const STORE_CATEGORY_SLUGS = ['wanita', 'pria', 'anak', 'keluarga'];

    public function home()
    {
        $featured = Product::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('name')
            ->take(4)
            ->get();

        $categories = Category::whereIn('slug', self::STORE_CATEGORY_SLUGS)->orderBy('id')->get();

        return view('store.home', compact('featured', 'categories'));
    }

    public function catalog(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'in:wanita,pria,anak,keluarga'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:price_asc,price_desc'],
        ]);

        $query = Product::with('category')->where('is_active', true);

        if (! empty($filters['category'])) {
            $query->whereHas('category', fn ($category) => $category->where('slug', $filters['category']));
        }

        if (! empty($filters['q'])) {
            $query->where('name', 'like', '%' . $filters['q'] . '%');
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (($filters['sort'] ?? null) === 'price_asc') {
            $query->orderBy('price')->orderBy('name');
        } elseif (($filters['sort'] ?? null) === 'price_desc') {
            $query->orderByDesc('price')->orderBy('name');
        } else {
            $query->orderBy('name');
        }

        $products = $query->paginate(20)->withQueryString();
        $categories = Category::whereIn('slug', self::STORE_CATEGORY_SLUGS)->orderBy('id')->get();

        return view('store.catalog', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        return view('store.show', compact('product'));
    }

    public function about()
    {
        return view('store.about');
    }

    public function contact()
    {
        return view('store.contact');
    }
}

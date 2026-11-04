<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    /**
     * Storefront home page with curated drops & spotlights.
     */
    public function home(): View
    {
        $categories = Category::roots()->with('children')->get();

        $featuredProducts = Product::query()
            ->active()
            ->featured()
            ->with(['category', 'primaryImage', 'images', 'variants'])
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::query()
            ->active()
            ->with(['category', 'primaryImage', 'images', 'variants'])
            ->latest()
            ->take(4)
            ->get();

        return view('storefront.home', compact('categories', 'featuredProducts', 'newArrivals'));
    }

    /**
     * Catalog browsing with multi-faceted filtering & sorting.
     */
    public function shop(Request $request): View
    {
        $categories = Category::roots()->with('children')->get();

        $products = Product::query()
            ->active()
            ->with(['category', 'primaryImage', 'images', 'variants'])
            ->filter($request->only([
                'category',
                'size',
                'color',
                'min_price',
                'max_price',
                'search',
                'sort',
            ]))
            ->paginate(12)
            ->withQueryString();

        $availableSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $availableColors = [
            'Onyx Black', 'Oatmeal', 'Charcoal Heather', 'Stone Camel',
            'Champagne Pearl', 'Sage Green', 'Raw Chalk', 'Taupe Mist',
        ];

        return view('storefront.shop', compact('products', 'categories', 'availableSizes', 'availableColors'));
    }

    /**
     * Product detail view with gallery and variants.
     */
    public function product(string $slug): View
    {
        $product = Product::query()
            ->active()
            ->where('slug', $slug)
            ->with(['category', 'images', 'variants'])
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage', 'variants'])
            ->take(4)
            ->get();

        return view('storefront.product', compact('product', 'relatedProducts'));
    }
}

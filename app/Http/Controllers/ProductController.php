<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * Display the products listing page.
     */
    public function index(Request $request): Response
    {
        $categorySlug = $request->string('category')->toString();
        $search = $request->string('q')->toString();

        $productsQuery = Product::query()
            ->with(['category:id,name,slug', 'media'])
            ->orderBy('id');

        if ($categorySlug !== '' && $categorySlug !== 'all') {
            $productsQuery->whereHas('category', function ($query) use ($categorySlug): void {
                $query->where('slug', $categorySlug);
            });
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = ProductResource::collection(
            $productsQuery
                ->paginate(8)
                ->withQueryString(),
        );

        $categories = CategoryResource::collection(
            Category::query()
                ->with('media')
                ->orderBy('id')
                ->get(['id', 'name', 'slug']),
        )->resolve();

        return Inertia::render('Products', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'category' => $categorySlug !== '' ? $categorySlug : 'all',
                'q' => $search,
                'sort' => 'popular',
            ],
        ]);
    }
}

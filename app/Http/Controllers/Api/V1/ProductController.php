<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductDetailResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponseTrait;

    /**
     * Display a paginated listing of products with filtering and sorting.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 12), 50);

        $products = Product::query()
            ->active()
            ->with(['category', 'images', 'primaryImage', 'variants'])
            ->filter($request->only([
                'category',
                'size',
                'color',
                'min_price',
                'max_price',
                'search',
                'sort',
            ]))
            ->paginate($perPage);

        return $this->successResponse([
            'items' => ProductResource::collection($products->items()),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    /**
     * Display single product detail by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $product = Product::query()
            ->active()
            ->where('slug', $slug)
            ->with(['category', 'images', 'variants'])
            ->first();

        if (! $product) {
            return $this->errorResponse('Product not found.', 404);
        }

        return $this->successResponse(new ProductDetailResource($product));
    }
}

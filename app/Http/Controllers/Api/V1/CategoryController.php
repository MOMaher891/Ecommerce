<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    /**
     * List all root categories with nested subcategories.
     */
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->active()
            ->roots()
            ->with(['children' => fn ($q) => $q->active()])
            ->withCount('products')
            ->get();

        return $this->successResponse(CategoryResource::collection($categories));
    }
}

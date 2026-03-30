<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API Controller for Product operations.
 *
 * Handles listing and viewing products.
 * Uses ProductRepository for data access and ProductResource for response formatting.
 */
class ProductController extends Controller
{
    public function __construct(
        protected ProductRepository $productRepository
    ) {}

    /**
     * List all products (paginated).
     *
     * GET /api/products
     */
    public function index(): AnonymousResourceCollection
    {
        $products = $this->productRepository->paginate(15);

        return ProductResource::collection($products);
    }

    /**
     * Get a single product by ID.
     *
     * GET /api/products/{id}
     */
    public function show(int $id): ProductResource|JsonResponse
    {
        $product = $this->productRepository->find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found.',
            ], 404);
        }

        return new ProductResource($product);
    }
}

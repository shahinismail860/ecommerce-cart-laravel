<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Repository for Product data access.
 *
 * Abstracts database queries for the Product model,
 * keeping controllers and services clean.
 */
class ProductRepository
{
    /**
     * Get all products.
     */
    public function all(): Collection
    {
        return Product::all();
    }

    /**
     * Get paginated list of products.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Product::paginate($perPage);
    }

    /**
     * Find a product by its ID.
     */
    public function find(int $id): ?Product
    {
        return Product::find($id);
    }

    /**
     * Find a product by ID or throw 404.
     */
    public function findOrFail(int $id): Product
    {
        return Product::findOrFail($id);
    }

    /**
     * Get only in-stock products.
     */
    public function getInStock(): Collection
    {
        return Product::inStock()->get();
    }
}

<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Exception;

class InventoryService
{
    /**
     * Get product by ID
     */
    public function getProduct($productId)
    {
        $product = Product::find($productId);
        if (!$product) {
            throw new Exception('Product not found.');
        }
        return $product;
    }

    /**
     * Validate stock
     */
    public function validateStock($productId, $quantity)
    {
        $product = $this->getProduct($productId);
        if ($product->stock < $quantity) {
            throw new Exception('Insufficient stock for product: ' . $product->name);
        }
    }

    /**
     * Reduce stock
     */
    public function reduceStock($productId, $quantity)
    {
        $product = $this->getProduct($productId);
        if ($product->stock < $quantity) {
            throw new Exception('Insufficient stock for product: ' . $product->name);
        }
        $product->stock -= $quantity;
        $product->save();
    }

    /**
     * Restore stock (on failure)
     */
    public function restoreStock($productId, $quantity)
    {
        $product = $this->getProduct($productId);
        $product->stock += $quantity;
        $product->save();
    }
}

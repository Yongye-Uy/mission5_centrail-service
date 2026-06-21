<?php
namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use App\Models\Product;
use App\Models\Category;

class CacheService {
    const KEY_PRODUCTS = 'products_all';
    const KEY_CATEGORIES = 'categories_all';
    const KEY_PRODUCT_PREFIX = 'product_';
    const KEY_CATEGORY_PREFIX = 'category_';
    const TTL = 3600;

    public function refreshProductsCache() {
        Cache::forget(self::KEY_PRODUCTS);
        $data = Product::with('category')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
        Cache::put(self::KEY_PRODUCTS, $data, self::TTL);
        return $data;
    }

    public function refreshCategoriesCache() {
        Cache::forget(self::KEY_CATEGORIES);
        $data = Category::with('products')->get();
        Cache::put(self::KEY_CATEGORIES, $data, self::TTL);
        return $data;
    }

    public function refreshAllCache() {
        return [
            'products' => $this->refreshProductsCache(),
            'categories' => $this->refreshCategoriesCache(),
        ];
    }
}
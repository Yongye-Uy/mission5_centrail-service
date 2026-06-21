<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class CacheController extends Controller {
    protected $cacheService;

    public function __construct(CacheService $cacheService) {
        $this->cacheService = $cacheService;
    }

    public function refreshAll() {
        $this->cacheService->refreshAllCache();
        return response()->json(['message' => 'Cache refreshed successfully']);
    }

    public function refreshProducts() {
        $this->cacheService->refreshProductsCache();
        return response()->json(['message' => 'Products cache refreshed']);
    }

    public function refreshCategories() {
        $this->cacheService->refreshCategoriesCache();
        return response()->json(['message' => 'Categories cache refreshed']);
    }

    public function clearAll() {
        Cache::flush();
        return response()->json(['message' => 'All cache cleared']);
    }
}
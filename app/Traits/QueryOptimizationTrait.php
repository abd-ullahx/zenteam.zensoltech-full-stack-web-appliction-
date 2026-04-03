<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Query Optimization Trait
 * Provides caching and query optimization helpers
 */
trait QueryOptimizationTrait
{
    /**
     * Cache key prefix for this trait
     */
    protected string $cachePrefix = 'app_cache_';

    /**
     * Get cached data or execute callback
     *
     * @param string $key Cache key
     * @param int $seconds TTL in seconds
     * @param callable $callback Function to execute if cache miss
     * @return mixed
     */
    protected function remember(string $key, int $seconds, callable $callback): mixed
    {
        $fullKey = $this->cachePrefix . $key;
        
        try {
            return Cache::remember($fullKey, $seconds, $callback);
        } catch (\Exception $e) {
            Log::warning('Cache error, falling back to direct query', [
                'key' => $fullKey,
                'error' => $e->getMessage()
            ]);
            return $callback();
        }
    }

    /**
     * Clear specific cache key
     */
    protected function clearCache(string $pattern): void
    {
        // Note: In production, use Cache::tags() for better cache management
        Cache::forget($this->cachePrefix . $pattern);
    }

    /**
     * Get optimized pagination with caching
     */
    protected function cachedPaginate($query, string $cacheKey, int $perPage = 15, int $cacheSeconds = 300)
    {
        $page = request()->get('page', 1);
        $fullKey = $cacheKey . '_page_' . $page;
        
        return $this->remember($fullKey, $cacheSeconds, function() use ($query, $perPage) {
            return $query->paginate($perPage);
        });
    }

    /**
     * Batch update with transaction
     */
    protected function batchUpdate(string $model, array $updates, string $whereColumn = 'id'): int
    {
        $count = 0;
        \DB::transaction(function() use ($model, $updates, $whereColumn, &$count) {
            foreach ($updates as $id => $data) {
                $count += $model::where($whereColumn, $id)->update($data);
            }
        });
        return $count;
    }
}

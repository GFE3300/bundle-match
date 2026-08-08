<?php

namespace App\Cache;

class BundleComparisonCacheKey
{
    /**
     * Generate a deterministic cache key for a bundle comparison request.
     */
    public static function generate(array $parameters): string
    {
        // Remove empty or null parameters to normalize the query
        $filtered = array_filter($parameters, function ($value) {
            return $value !== null && $value !== '';
        });

        // Sort by key to ensure the same parameters always produce the same hash regardless of input order
        ksort($filtered);

        // Serialize and hash
        $hash = md5(json_encode($filtered));

        return "bundle-comparison:{$hash}";
    }
}

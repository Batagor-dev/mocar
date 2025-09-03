<?php

if (!function_exists('assetx')) {
    function assetx($type, $path = '')
    {
        $basePaths = config('assetx.paths');

        if (!array_key_exists($type, $basePaths)) {
            return asset(ltrim($path, '/'));
        }

        $prefix = $basePaths[$type];

        if (filter_var($prefix, FILTER_VALIDATE_URL)) {
            return rtrim($prefix, '/') . '/' . ltrim($path, '/');
        }

        return asset($prefix . ltrim($path, '/'));
    }
}

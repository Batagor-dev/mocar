<?php

if (!function_exists('image_exists')) {
    /**
     * Cek apakah file image ada di public/storage atau public
     *
     * @param string $path
     * @return bool
     */
    function image_exists($path)
    {
        if (!$path) return false;

        // cek di storage
        if (file_exists(storage_path('app/public/' . $path))) {
            return true;
        }

        // cek di public
        if (file_exists(public_path($path))) {
            return true;
        }

        return false;
    }
}

if (!function_exists('safe_image')) {
    /**
     * Ambil URL image kalau ada, kalau tidak fallback ke default
     *
     * @param string $path
     * @param string $default
     * @return string
     */
    function safe_image($path, $default = 'images/default.png')
    {
        if (image_exists($path)) {
            // cek di storage
            if (file_exists(storage_path('app/public/' . $path))) {
                return asset('storage/' . ltrim($path, '/'));
            }

            // cek di public
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        // fallback
        return asset($default);
    }
}

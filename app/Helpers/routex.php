<?php

if (!function_exists('safe_route')) {
    /**
     * Generate URL hanya jika route ada
     *
     * @param string $name
     * @param array $params
     * @param bool $absolute
     * @return string|null
     */
    function safe_route($name, $params = [], $absolute = true)
    {
        if (Route::has($name)) {
            return route($name, $params, $absolute);
        }

        return '#';
    }
}

if(!function_exists('isMenuActive')){
    // rekursif: apakah $item atau salah satu child-nya aktif?
    function isMenuActive($menuItem): bool {
        if($menuItem['route'] != null){
            $prefix  = explode('.', $menuItem['route'] )[0] ?? null;
            $route = $prefix.'.*';
            if (request()->routeIs($route)) {
                return true;
            }
        }

        foreach ($menuItem['child'] ?? [] as $child) {
            if (isMenuActive($child)) {
                return true;
            }
        }
        return false;
    }
}

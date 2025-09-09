<?php

use App\Repositories\SettingRepository;
use Illuminate\Support\Arr;

if (! function_exists('setting')) {
    /**
     * Get or set settings.
     *
     * - setting()                => returns all settings as nested stdClass (eg. $settings->general->app_name)
     * - setting('general.app')   => returns single value or null
     * - setting('general.app', 'v') => set value and return it
     */
    function setting(string $key = null, $value = null)
    {
        /** @var SettingRepository $repo */
        $repo = app(SettingRepository::class);

        // no args => return ALL settings as nested stdClass
        if (func_num_args() === 0) {
            $flat = $repo->all(); // returns array: ['general.app_name' => '...']
            $nested = [];

            foreach ($flat as $flatKey => $v) {
                // use Arr::set to convert dot keys into nested array
                Arr::set($nested, $flatKey, $v);
            }

            // convert nested array -> object (stdClass) recursively
            return json_decode(json_encode($nested));
        }

        // GET
        if (func_num_args() === 1) {
            return $repo->get($key);
        }

        // SET
        return $repo->set($key, $value);
    }
}

if(!function_exists('profile')){
    function profile(){
        return app(Admin\Profile\Interfaces\ProfileServiceInterface::class)->findProfileByUser(auth()->user()->id);
    }
}

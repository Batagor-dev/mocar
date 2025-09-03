<?php

namespace Admin\Pengaturan\Services;

use Illuminate\Http\Request;
use App\Settings\GeneralSettings;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;

class PengaturanService implements PengaturanServiceInterface
{
    public function update(Request $request, GeneralSettings $settings): GeneralSettings
    {
        foreach ($request->all() as $key => $value) {
            if ($request->hasFile($key)) {
                $value = $request->file($key)->store('settings', 'public');
            }
            if (property_exists($settings, $key)) {
                $settings->$key = $value;
            }
        }

        $settings->save();

        return $settings;
    }
}

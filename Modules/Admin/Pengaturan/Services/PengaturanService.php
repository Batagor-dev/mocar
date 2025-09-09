<?php

namespace Admin\Pengaturan\Services;

use Illuminate\Http\Request;
use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;
use App\Repositories\SettingRepository;

class PengaturanService implements PengaturanServiceInterface
{
    protected SettingRepository $settings;

    public function __construct(SettingRepository $settings)
    {
        $this->settings = $settings;
    }

    public function update(Request $request): array
    {
        $data = $request->validated(); // nested array

        // flatten ke dot notation
        $flatten = $this->flattenArray($data);

        foreach ($flatten as $key => $value) {
            // kalau upload file
            if ($request->hasFile($key)) {
                $value = $request->file($key)->store('settings', 'public');
            }

            // simpan pakai repository
            $this->settings->set($key, $value);
        }

        // return semua setting terbaru
        return $this->settings->all();
    }

    /**
     * Flatten nested array ke dot notation
     * Contoh: ['general' => ['app_name'=>'CMS']] -> ['general.app_name'=>'CMS']
     */
    protected function flattenArray(array $array, string $prefix = ''): array
    {
        $result = [];

        foreach ($array as $key => $value) {
            $fullKey = $prefix === '' ? $key : "$prefix.$key";

            if (is_array($value)) {
                $result = array_merge($result, $this->flattenArray($value, $fullKey));
            } else {
                $result[$fullKey] = $value;
            }
        }

        return $result;
    }
}


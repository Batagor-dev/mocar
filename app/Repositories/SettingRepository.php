<?php

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingRepository
{
    protected string $cacheKey = 'settings.all';

    /**
     * Ambil semua settings (cached).
     */
    public function all(): array
    {
        return Cache::rememberForever($this->cacheKey, function () {
            return Setting::all()
                ->mapWithKeys(fn ($item) => ["{$item->group}.{$item->name}" => $item->payload])
                ->toArray();
        });
    }

    /**
     * Ambil setting berdasarkan key.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    /**
     * Set/update setting.
     */
    public function set(string $key, mixed $value): mixed
    {
        [$group, $name] = explode('.', $key, 2);

        Setting::updateOrCreate(
            ['group' => $group, 'name' => $name],
            ['payload' => $value ?? 'null']
        );

        // refresh cache
        Cache::forget($this->cacheKey);

        return $value;
    }

    /**
     * Hapus setting.
     */
    public function delete(string $key): bool
    {
        [$group, $name] = explode('.', $key, 2);

        $deleted = Setting::where('group', $group)->where('name', $name)->delete();

        Cache::forget($this->cacheKey);

        return $deleted > 0;
    }
}

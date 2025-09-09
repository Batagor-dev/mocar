<?php

namespace Admin\Pengaturan\Interfaces;

use Illuminate\Http\Request;

interface PengaturanServiceInterface
{
    /**
     * Update settings
     *
     * @param Request $request
     * @return array Updated settings
     */
    public function update(Request $request): array;
}


<?php

namespace Admin\Pengaturan\Interfaces;

use App\Settings\GeneralSettings;
use Illuminate\Http\Request;

interface PengaturanServiceInterface
{
    public function update(Request $request, GeneralSettings $settings): GeneralSettings;
}

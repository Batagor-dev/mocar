<?php

namespace Admin\Pengaturan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Admin\Pengaturan\Http\Requests\UpdateGeneralSettingSEORequest;
use App\Settings\GeneralSettings;

use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;

class PengaturanSEOController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(GeneralSettings $settings)
    {
        return view('pengaturan::seo',compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateGeneralSettingSEORequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateGeneralSettingSEORequest $request, PengaturanServiceInterface $generalSettingServices, GeneralSettings $settings)
    {
        $generalSettingServices->update($request, $settings);
        return redirect()->back()->with('success', 'Settings updated!');
    }
}

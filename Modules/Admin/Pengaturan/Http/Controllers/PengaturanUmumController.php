<?php

namespace Admin\Pengaturan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Admin\Pengaturan\Http\Requests\UpdateGeneralSettingRequest;
use Admin\Pengaturan\Http\Requests\UpdateGeneralSettingSEORequest;
use App\Settings\GeneralSettings;

use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;
use Illuminate\Support\Facades\Gate;

class PengaturanUmumController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(): Renderable
    {
        Gate::authorize('umum.view');
        // ambil semua setting
        $settings = setting(); // helper → return object dari SettingRepository
        return view('pengaturan::umum', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateGeneralSettingRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateGeneralSettingRequest $request, PengaturanServiceInterface $generalSettingServices, GeneralSettings $settings)
    {
        Gate::authorize('umum.create');
        $this->service->update($request);
        return redirect()->back()->with('success', 'Settings updated!');
    }
}

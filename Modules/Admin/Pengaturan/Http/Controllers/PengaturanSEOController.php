<?php

namespace Admin\Pengaturan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Admin\Pengaturan\Http\Requests\UpdateGeneralSettingSEORequest;
use App\Settings\GeneralSettings;

use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;
use Illuminate\Support\Facades\Gate;

class PengaturanSEOController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(): Renderable
    {
        Gate::authorize('seo.view');
        // ambil semua setting dari repository
        $settings = setting(); // helper → ambil SettingRepository (cached)
        return view('pengaturan::seo', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateGeneralSettingSEORequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateGeneralSettingSEORequest $request)
    {
        Gate::authorize('seo.create');
        // service handle update
        $this->service->update($request);
        return redirect()->back()->with('success', 'SEO settings updated!');
    }
}

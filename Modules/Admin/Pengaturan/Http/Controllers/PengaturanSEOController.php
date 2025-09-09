<?php

namespace Admin\Pengaturan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Admin\Pengaturan\Http\Requests\UpdateGeneralSettingSEORequest;
use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;
use Illuminate\Support\Facades\Gate;

class PengaturanSEOController extends Controller
{
    protected PengaturanServiceInterface $service;

    public function __construct(PengaturanServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display SEO settings
     */
    public function index(): Renderable
    {
        Gate::authorize('seo.view');
        // ambil semua setting dari repository
        $settings = setting(); // helper → ambil SettingRepository (cached)
        return view('pengaturan::seo', compact('settings'));
    }

    /**
     * Update SEO settings
     */
    public function update(UpdateGeneralSettingSEORequest $request)
    {
        Gate::authorize('seo.create');
        // service handle update
        $this->service->update($request);
        return redirect()->back()->with('success', 'SEO settings updated!');
    }
}


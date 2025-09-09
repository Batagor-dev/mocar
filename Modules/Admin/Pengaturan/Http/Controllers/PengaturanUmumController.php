<?php

namespace Admin\Pengaturan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Admin\Pengaturan\Http\Requests\UpdateGeneralSettingRequest;
use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;
use Illuminate\Support\Facades\Gate;

class PengaturanUmumController extends Controller
{
    protected PengaturanServiceInterface $service;

    public function __construct(PengaturanServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display settings
     */
    public function index(): Renderable
    {
        Gate::authorize('umum.view');
        // ambil semua setting
        $settings = setting(); // helper → return object dari SettingRepository
        return view('pengaturan::umum', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(UpdateGeneralSettingRequest $request)
    {
        Gate::authorize('umum.create');
        $this->service->update($request);
        return redirect()->back()->with('success', 'Settings updated!');
    }
}


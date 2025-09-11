<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use Image;

class BannerController extends Controller
{
    public function index()
    {
        $this->data['banners'] = Banner::all();
        return view('banner.index', $this->data);
    }

    public function create()
    {
        $this->data['banners'] = Banner::all();
        $this->data['action'] = route('banner.store');
        return view('banner.create', $this->data);
    }

    public function store(StoreBannerRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.jpg';
            $path = 'banner/' . $filename;

            // Buat dan crop gambar ke 16:9
            $image = Image::make($file)
                ->fit(1920, 1080)
                ->encode('jpg', 90);

            // Simpan ke disk 'public'
            \Storage::disk('public')->put($path, $image);

            $data['photo'] = $path;
        }

        Banner::create($data);

        return redirect()->route('banner.index')->with('success', 'New banner has been created!');
    }

    public function edit(Banner $banner)
    {
        $this->data['banners'] = Banner::all();
        $this->data['banner_data'] = $banner;
        $this->data['action'] = route('banner.update', $banner->uuid); // route untuk update
        return view('banner.edit', $this->data);
    }

    public function update(UpdateBannerRequest $request, Banner $banner)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($banner->photo && \Storage::disk('public')->exists($banner->photo)) {
                \Storage::disk('public')->delete($banner->photo);
            }

            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.jpg';
            $path = 'banner/' . $filename;

            $image = Image::make($file)
                ->fit(1920, 1080)
                ->encode('jpg', 90);

            \Storage::disk('public')->put($path, $image);

            $data['photo'] = $path;
        }

        $banner->update($data);

        return redirect()->route('banner.index')->with('success', 'Banner has been updated!');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('banner.index')->with('success', 'Banner has been deleted!');
    }
}

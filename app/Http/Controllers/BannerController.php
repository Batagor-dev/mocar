<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;

use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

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
            $file           = $request->file('photo');
            $extension      = $file->getClientOriginalExtension();

            $baseName       = Str::slug($request->name);
            $websiteName    = Str::slug(config('app.name'));
            $timestamp      = time();

            $path           = storage_path('app/public/banner/');
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            $filename   = "{$baseName}-{$websiteName}-{$timestamp}.{$extension}";

            $driver         = new GdDriver();

            // Buat ImageManager instance
            $manager        = new ImageManager($driver); // atau 'imagick' jika tersedia

            // Buat dan crop gambar ke 16:9
            $resizedImage   = $manager->read($file->getRealPath())->cover(1920, 1080);

            $resizedImage->save($path . $filename, 90);

            $data['photo'] = 'banner/'.$filename;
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
            $file           = $request->file('photo');
            $extension      = $file->getClientOriginalExtension();

            $baseName       = Str::slug($request->name);
            $websiteName    = Str::slug(config('app.name'));
            $timestamp      = time();

            $path           = storage_path('app/public/banner/');
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            $filename   = "{$baseName}-{$websiteName}-{$timestamp}.{$extension}";

            $driver         = new GdDriver();

            // Buat ImageManager instance
            $manager        = new ImageManager($driver); // atau 'imagick' jika tersedia

            // Buat dan crop gambar ke 16:9
            $resizedImage   = $manager->read($file->getRealPath())->cover(1920, 1080);

            $resizedImage->save($path . $filename, 90);

            $data['photo'] = 'banner/'.$filename;

            // Hapus foto lama
            if ($banner->photo && \Storage::disk('public')->exists($banner->photo)) {
                \Storage::disk('public')->delete($banner->photo);
            }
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

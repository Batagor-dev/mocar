<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Merek;
use App\Models\Type;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class CarController extends Controller
{
    public function index()
    {
        $this->data['cars'] = Car::with(['merek','type','author'])->get();
        return view('car.index', $this->data);
    }

    public function create()
    {
        $this->data['mereks'] = Merek::all();
        $this->data['types'] = Type::all();
        $this->data['action'] = route('car.store');
        return view('car.create', $this->data);
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();

            // simpan sementara di original
            $path = $file->storeAs('uploads/cars/original', $filename, 'public');

            return response()->json(['path' => $path]);
        }
        return response()->json(['error' => 'No file uploaded'], 400);
    }

    private function processImage($filePath, $name)
    {
        $manager = new ImageManager(new GdDriver());

        $sizes = [
            'large'  => [1920, 1080],
            'medium' => [1440, 810],
            'small'  => [576, 324],
        ];

        // buat base nama SEO
        $baseName    = Str::slug($name);
        $websiteName = Str::slug(config('app.name'));
        $timestamp   = time();

        $paths = [];

        foreach ($sizes as $key => [$w, $h]) {
            // nama file SEO-friendly
            $filename = "{$baseName}-{$websiteName}-{$key}-{$timestamp}.jpg";

            // path relatif di storage/app/public
            $path = "uploads/banner/{$key}/{$filename}";

            // pastikan folder ada
            Storage::disk('public')->makeDirectory("uploads/banner/{$key}");

            // resize + crop fix 16:9
            $img = $manager->read($filePath)->cover($w, $h);

            // simpan ke storage public
            Storage::disk('public')->put($path, (string) $img->encodeByExtension('jpg', 90));

            // simpan path untuk return
            $paths[$key] = $path;
        }

        return $paths;
    }

    public function store(StoreCarRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $finalImages = [];

        foreach ($request->images as $originalPath) {
            $filePath = storage_path('app/public/' . $originalPath);

            $paths = $this->processImage($filePath, $request->input('name'));
            $finalImages[] = $paths;

            // hapus original
            Storage::disk('public')->delete($originalPath);
        }

        $data['images'] = json_encode($finalImages);

        Car::create($data);

        return redirect()->route('car.index')->with('success', 'New Car has been created!');
    }

    public function edit(Car $car)
    {
        $this->data['mereks'] = Merek::all();
        $this->data['types'] = Type::all();
        $this->data['car_data'] = $car;
        $this->data['action'] = route('car.update', $car->uuid);
        return view('car.edit', $this->data);
    }

    public function update(UpdateCarRequest $request, Car $car)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $finalImages = [];

        if ($request->has('images')) {
            foreach ($request->images as $path) {
                if (str_starts_with($path, 'uploads/cars/original')) {
                    // === GAMBAR BARU ===
                    $filePath = storage_path('app/public/' . $path);

                    $paths = $this->processImage($filePath, $request->input('name'));
                    $finalImages[] = $paths;

                    Storage::disk('public')->delete($path);

                } else {
                    // === GAMBAR LAMA ===
                    $existing = json_decode($car->images, true) ?? [];
                    $found = collect($existing)->first(function ($item) use ($path) {
                        return in_array($path, $item);
                    });
                    if ($found) {
                        $finalImages[] = $found;
                    }
                }
            }
        }

        $data['images'] = json_encode($finalImages ?: json_decode($car->images, true));

        $car->update($data);

        return redirect()->route('car.index')->with('success', 'Car has been updated!');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('car.index')->with('success', 'Car has been deleted!');
    }
}

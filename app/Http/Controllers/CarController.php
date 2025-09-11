<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Merek;
use App\Models\Type;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Image;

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

    private function processImage($filePath, $filename)
    {
        // ukuran target fix
        $largeWidth = 1920; $largeHeight = 1080;
        $mediumWidth = 1440; $mediumHeight = 810;
        $smallWidth = 576;  $smallHeight = 324;

        $paths = [
            'small'  => "uploads/cars/small/{$filename}",
            'medium' => "uploads/cars/medium/{$filename}",
            'large'  => "uploads/cars/large/{$filename}",
        ];

        // Large (1920x1080 fix)
        $img = Image::make($filePath)->fit($largeWidth, $largeHeight);
        Storage::disk('public')->put($paths['large'], (string) $img->encode('jpg', 90));

        // Medium (1440x810 fix)
        $img = Image::make($filePath)->fit($mediumWidth, $mediumHeight);
        Storage::disk('public')->put($paths['medium'], (string) $img->encode('jpg', 90));

        // Small (576x324 fix)
        $img = Image::make($filePath)->fit($smallWidth, $smallHeight);
        Storage::disk('public')->put($paths['small'], (string) $img->encode('jpg', 90));

        return $paths;
    }

    public function store(StoreCarRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $finalImages = [];

        foreach ($request->images as $originalPath) {
            $filePath = storage_path('app/public/' . $originalPath);

            // selalu pakai nama unik .jpg
            $filename = uniqid() . '.jpg';

            $paths = $this->processImage($filePath, $filename);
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
                    $filename = uniqid() . '.jpg';

                    $paths = $this->processImage($filePath, $filename);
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

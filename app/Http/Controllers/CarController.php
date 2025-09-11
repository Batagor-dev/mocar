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

            // hanya simpan original (sementara)
            $path = $file->storeAs('uploads/cars/original', $filename, 'public');

            return response()->json(['path' => $path]);
        }
        return response()->json(['error' => 'No file uploaded'], 400);
    }

    public function store(StoreCarRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $finalImages = [];

        foreach ($request->images as $originalPath) {
            $filePath = storage_path('app/public/' . $originalPath);
            $filename = basename($filePath);

            // Ukuran
            $largeWidth = 1920;
            $largeHeight = 1080;
            $mediumWidth = intval($largeWidth * 0.75);  // 1440
            $mediumHeight = intval($largeHeight * 0.75); // 810
            $smallWidth = intval($largeWidth * 0.3);     // 576
            $smallHeight = intval($largeHeight * 0.3);   // 324

            $paths = [
                'small'  => "uploads/cars/small/{$filename}",
                'medium' => "uploads/cars/medium/{$filename}",
                'large'  => "uploads/cars/large/{$filename}",
            ];

            // Large 1920x1080
            $img = Image::make($filePath)->fit($largeWidth, $largeHeight);
            Storage::disk('public')->put($paths['large'], (string) $img->encode('jpg', 90));

            // Medium 75% dari large
            $img = Image::make($filePath)->fit($mediumWidth, $mediumHeight);
            Storage::disk('public')->put($paths['medium'], (string) $img->encode('jpg', 90));

            // Small 30% dari large
            $img = Image::make($filePath)->fit($smallWidth, $smallHeight);
            Storage::disk('public')->put($paths['small'], (string) $img->encode('jpg', 90));

            $finalImages[] = $paths;

            // Hapus file original sementara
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

        if($request->has('images')) {
            foreach ($request->images as $originalPath) {
                $filePath = storage_path('app/public/' . $originalPath);
                $filename = basename($filePath);

                // Ukuran
                $largeWidth = 1920;
                $largeHeight = 1080;
                $mediumWidth = intval($largeWidth * 0.75);
                $mediumHeight = intval($largeHeight * 0.75);
                $smallWidth = intval($largeWidth * 0.3);
                $smallHeight = intval($largeHeight * 0.3);

                $paths = [
                    'small'  => "uploads/cars/small/{$filename}",
                    'medium' => "uploads/cars/medium/{$filename}",
                    'large'  => "uploads/cars/large/{$filename}",
                ];

                // Large
                $img = Image::make($filePath)->fit($largeWidth, $largeHeight);
                Storage::disk('public')->put($paths['large'], (string) $img->encode('jpg', 90));

                // Medium
                $img = Image::make($filePath)->fit($mediumWidth, $mediumHeight);
                Storage::disk('public')->put($paths['medium'], (string) $img->encode('jpg', 90));

                // Small
                $img = Image::make($filePath)->fit($smallWidth, $smallHeight);
                Storage::disk('public')->put($paths['small'], (string) $img->encode('jpg', 90));

                $finalImages[] = $paths;

                Storage::disk('public')->delete($originalPath);
            }
        }

        // Jika tidak ada images baru, tetap gunakan existing (sudah di Dropzone)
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

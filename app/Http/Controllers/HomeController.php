<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Car;
use App\Models\Merek;
use App\Models\Type;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Ambil banner
        $banners = Banner::all();

        // Query dasar mobil + relasi
        $query = Car::with(['merek', 'type']);

        // Search global (name, description, keywords, tahun)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('keywords', 'like', "%{$search}%")
                ->orWhere('tahun', 'like', "%{$search}%");
            });
        }

        // Filter
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }
        if ($request->filled('type_id')) {
            $query->where('type_id', $request->type_id);
        }

        // Ambil hasil query dengan pagination
        $perPage = $request->input('per_page', 15); // default 15
        $cars = $query->paginate($perPage)->appends($request->all());

        // Data filter
        $years = Car::select('tahun')->distinct()->pluck('tahun');
        $mereks = Merek::all();
        $types = Type::all();

        return view('frontend.index', compact(
            'banners',
            'cars',
            'years',
            'mereks',
            'types'
        ));
    }

    public function carDetail($slug)
    {
        // Ambil data mobil + relasi
        $car = Car::with(['merek', 'type'])->where('slug', $slug)->firstOrFail();

        // Bisa ambil data terkait, misalnya mobil lain dengan merek sama
        $relatedCars = Car::with(['merek', 'type'])
            ->where('merek_id', $car->merek_id)
            ->where('id', '!=', $car->id)
            ->limit(4)
            ->get();

        return view('frontend.car-detail', compact('car', 'relatedCars'));
    }
}


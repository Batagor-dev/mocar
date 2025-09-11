<?php

namespace App\Http\Controllers;

use App\Models\Merek;
use App\Http\Requests\StoreMerekRequest;
use App\Http\Requests\UpdateMerekRequest;

class MerekController extends Controller
{
    public function index()
    {
        $this->data['mereks'] = Merek::all();
        return view('merek.index', $this->data);
    }

    public function create()
    {
        $this->data['mereks'] = Merek::all();
        $this->data['action'] = route('merek.store');
        return view('merek.create', $this->data);
    }

    public function store(StoreMerekRequest $request)
    {
        $data = $request->validated();

        Merek::create($data);

        return redirect()->route('merek.index')->with('success', 'New Merek has been created!');
    }

    public function edit(Merek $merek)
    {
        $this->data['mereks'] = Merek::all();
        $this->data['merek_data'] = $merek;
        $this->data['action'] = route('merek.update', $merek->uuid); // route untuk update
        return view('merek.edit', $this->data);
    }

    public function update(UpdateMerekRequest $request, Merek $merek)
    {
        $data = $request->validated();

        $merek->update($data);

        return redirect()->route('merek.index')->with('success', 'Merek has been updated!');
    }

    public function destroy(Merek $merek)
    {
        $merek->delete();
        return redirect()->route('merek.index')->with('success', 'Merek has been deleted!');
    }
}

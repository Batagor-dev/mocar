<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Http\Requests\StoreTypeRequest;
use App\Http\Requests\UpdateTypeRequest;

class TypeController extends Controller
{
    public function index()
    {
        $this->data['types'] = Type::all();
        return view('type.index', $this->data);
    }

    public function create()
    {
        $this->data['types'] = Type::all();
        $this->data['action'] = route('type.store');
        return view('type.create', $this->data);
    }

    public function store(StoreTypeRequest $request)
    {
        $data = $request->validated();

        Type::create($data);

        return redirect()->route('type.index')->with('success', 'New Type has been created!');
    }

    public function edit(Type $type)
    {
        $this->data['types'] = Type::all();
        $this->data['type_data'] = $type;
        $this->data['action'] = route('type.update', $type->uuid); // route untuk update
        return view('type.edit', $this->data);
    }

    public function update(UpdateTypeRequest $request, Type $type)
    {
        $data = $request->validated();

        $type->update($data);

        return redirect()->route('type.index')->with('success', 'Type has been updated!');
    }

    public function destroy(Type $type)
    {
        $type->delete();
        return redirect()->route('type.index')->with('success', 'Type has been deleted!');
    }
}

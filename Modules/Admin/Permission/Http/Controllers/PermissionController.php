<?php

namespace Admin\Permission\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Admin\Permission\Http\Requests\StorePermissionRequest;
use Admin\Permission\Http\Requests\UpdatePermissionRequest;

use Admin\Permission\Interfaces\PermissionServiceInterface;
use Admin\Permission\DataTables\PermissionDataTable;

class PermissionController extends Controller
{
    protected PermissionServiceInterface $service;

    public function __construct(PermissionServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('permission.view');
        return view('permission::index');
    }

    public function dataTable(PermissionDataTable $dataTable)
    {
        return $dataTable
                ->addColumn('action', function ($row) {
                    return $this->action($row);
                })
                ->editColumn('created_at', function ($row) {
                    return to_id_time($row->created_at);
                })
                ->editColumn('updated_at', function ($row) {
                    return to_id_time($row->updated_at);
                })
                ->make();
    }

    private function action($row): string
    {
        return view('partials.table-action', [
            'user'      => $row,
            'link'      => [
                'GET'   => [
                    [
                        'icon'  => 'edit',
                        'route' => safe_route('permission.edit', $row->uuid),
                        'title' => 'Edit Permission '.$row->name,
                        'class' => 'btn-secondary'
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('permission.destroy', $row->uuid),
                        'title' => 'Hapus Permission '.$row->name,
                        'class' => 'btn-danger'
                    ]
                ]
            ]
        ])->render();
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        Gate::authorize('permission.create');
        return view('permission::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StorePermissionRequest $request
     * @return Renderable
     */
    public function store(StorePermissionRequest $request)
    {
        Gate::authorize('permission.create');
        $this->service->create($request->validated());
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->route('permission.index')->with('success','Berhasil menambahkan permission baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('permission::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('permission.update');
        $permission = $this->service->findWithParent($id);
        return view('permission::edit',compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdatePermissionRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdatePermissionRequest $request, $id)
    {
        Gate::authorize('permission.update');
        $this->service->update($id, $request->validated());
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->route('permission.index')->with('success','Berhasil merubah permission');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('permission.delete');
        $this->service->delete($id);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        return redirect()->route('permission.index')->with('success','Berhasil menghapus permission');
    }

    public function induk(Request $request)
    {
        Gate::authorize('permission.view');
        return response()->json(
            $this->service->getPermissionGroups($request->except(['_token'])),
            200
        );
    }
}

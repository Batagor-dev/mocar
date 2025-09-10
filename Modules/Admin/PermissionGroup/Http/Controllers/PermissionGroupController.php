<?php

namespace Admin\PermissionGroup\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Admin\PermissionGroup\Http\Requests\StorePermissionGroupRequest;
use Admin\PermissionGroup\Http\Requests\UpdatePermissionGroupRequest;

use Admin\PermissionGroup\Interfaces\PermissionGroupServiceInterface;
use Admin\PermissionGroup\DataTables\PermissionGroupDataTable;

class PermissionGroupController extends Controller
{
    protected PermissionGroupServiceInterface $service;

    public function __construct(PermissionGroupServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('permission-group.view');
        return view('permissiongroup::index');
    }

    public function dataTable(PermissionGroupDataTable $dataTable)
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
                        'route' => safe_route('permission-group.edit', $row->uuid),
                        'title' => 'Edit Pengguna '.$row->username,
                        'class' => 'btn-secondary',
                        'permission' => 'Permission Group Update',
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('permission-group.destroy', $row->uuid),
                        'title' => 'Hapus Pengguna '.$row->username,
                        'class' => 'btn-danger',
                        'permission' => 'Permission Group Delete'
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
        Gate::authorize('permission-group.create');
        return view('permissiongroup::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StorePermissionGroupRequest $request
     * @return Renderable
     */
    public function store(StorePermissionGroupRequest $request)
    {
        Gate::authorize('permission-group.create');
        $this->service->create($request->validated());
        return redirect()->route('permission-group.index')->with('success','Berhasil menambahkan permission group baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('permissiongroup::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('permission-group.update');
        $permissionGroup = $this->service->findWithParent($id);
        return view('permissiongroup::edit',compact('permissionGroup'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdatePermissionGroupRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdatePermissionGroupRequest $request, $id)
    {
        Gate::authorize('permission-group.update');
        $this->service->update($id, $request->validated());
        return redirect()->route('permission-group.index')->with('success','Berhasil merubah permission group');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('permission-group.delete');
        $this->service->delete($id);
        return redirect()->route('permission-group.index')->with('success','Berhasil menghapus permission group');
    }

    public function induk(Request $request)
    {
        Gate::authorize('permission-group.view');
        return response()->json(
            $this->service->searchByName($request->input('search')),
            200
        );
    }
}

<?php

namespace Admin\Role\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Admin\Role\Http\Requests\StoreRoleRequest;
use Admin\Role\Http\Requests\UpdateRoleRequest;

use Admin\Role\Interfaces\RoleServiceInterface;
use Admin\Role\DataTables\RoleDataTable;

class RoleController extends Controller
{
    protected RoleServiceInterface $service;

    public function __construct(RoleServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('role.view');
        return view('role::index');
    }

    public function dataTable(RoleDataTable $dataTable)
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
                        'route' => safe_route('role.edit', $row->uuid),
                        'title' => 'Edit Role '.$row->name,
                        'class' => 'btn-secondary'
                    ],
                    [
                        'icon'  => 'box',
                        'route' => safe_route('role.permission.create',$row->uuid),
                        'title' => 'Permission '.$row->name,
                        'class' => 'btn-success'
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('role.destroy', $row->uuid),
                        'title' => 'Hapus Role '.$row->name,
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
        Gate::authorize('role.create');
        return view('role::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreRoleRequest $request
     * @return Renderable
     */
    public function store(StoreRoleRequest $request)
    {
        Gate::authorize('role.create');
        $this->service->create($request->validated());
        return redirect()->route('role.index')->with('success','Berhasil menambahkan role baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('role::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('role.update');
        $role = $this->service->find($id);
        return view('role::edit',compact('role'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateRoleRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateRoleRequest $request, $id)
    {
        Gate::authorize('role.update');
        $this->service->update($id, $request->validated());
        return redirect()->route('role.index')->with('success','Berhasil merubah role');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('role.delete');
        $this->service->delete($id);
        return redirect()->route('role.index')->with('success','Berhasil menghapus role');
    }

    public function permission_create($id)
    {
        Gate::authorize('role.permission');
        $role = $this->service->find($id);
        return view('role::permission',compact('role'));
    }

    public function permission_data($id)
    {
        Gate::authorize('role.permission');
        $role               = $this->service->find($id);
        return $this->service->getTreePermission($role->permissions->pluck('name')->toArray());
    }

    public function permission_store(Request $request, $id)
    {
        Gate::authorize('role.permission');
        $this->service->permissions($id, $request->except(['_token','_method']));
        return redirect()->route('role.index')->with('success','Sinkronisasai Permission dengan Role');
    }
}

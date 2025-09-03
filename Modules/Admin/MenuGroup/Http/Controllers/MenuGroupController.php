<?php

namespace Admin\MenuGroup\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Admin\MenuGroup\Http\Requests\StoreMenuGroupRequest;
use Admin\MenuGroup\Http\Requests\UpdateMenuGroupRequest;

use Admin\MenuGroup\Interfaces\MenuGroupServiceInterface;
use Admin\MenuGroup\DataTables\MenuGroupDataTable;

class MenuGroupController extends Controller
{
    protected MenuGroupServiceInterface $service;

    public function __construct(MenuGroupServiceInterface $service) {
        $this->service = $service;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('menugroup::index');
    }

    public function dataTable(MenuGroupDataTable $dataTable)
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
                        'route' => safe_route('menu-group.edit', $row->uuid),
                        'title' => 'Edit Menu Group '.$row->name,
                        'class' => 'btn-secondary'
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('menu-group.destroy', $row->uuid),
                        'title' => 'Hapus Menu Group '.$row->name,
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
        return view('menugroup::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreMenuGroupRequest $request
     * @return Renderable
     */
    public function store(StoreMenuGroupRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('menu-group.index')->with('success','Berhasil menambahkan menu group baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('menugroup::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $menuGroup = $this->service->find($id);
        return view('menugroup::edit',compact('menuGroup'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateMenuGroupRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateMenuGroupRequest $request, $id)
    {
        $this->service->update($id, $request->validated());
        return redirect()->route('menu-group.index')->with('success','Berhasil merubah menu group');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('menu-group.index')->with('success','Berhasil menghapus menu group');
    }
}

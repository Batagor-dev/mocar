<?php

namespace Admin\Menu\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Admin\Menu\Http\Requests\StoreMenuRequest;
use Admin\Menu\Http\Requests\UpdateMenuRequest;

use Admin\Menu\Interfaces\MenuServiceInterface;
use Admin\Menu\DataTables\MenuDataTable;

class MenuController extends Controller
{
    protected MenuServiceInterface $service;

    public function __construct(MenuServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('menu.view');
        return view('menu::index');
    }

    public function dataTable(MenuDataTable $dataTable)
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
                        'route' => safe_route('menu.edit', $row->uuid),
                        'title' => 'Edit Menu '.$row->name,
                        'class' => 'btn-secondary'
                    ],
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('menu.destroy', $row->uuid),
                        'title' => 'Hapus Menu '.$row->name,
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
        Gate::authorize('menu.create');
        return view('menu::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreMenuRequest $request
     * @return Renderable
     */
    public function store(StoreMenuRequest $request)
    {
        Gate::authorize('menu.create');
        $this->service->create($request->validated());
        return redirect()->route('menu.index')->with('success','Berhasil menambahkan menu baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('menu::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('menu.update');
        $menu = $this->service->findMenuWithPermissionGroupMenuGroupMenuParent($id);
        return view('menu::edit',compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateMenuRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateMenuRequest $request, $id)
    {
        Gate::authorize('menu.update');
        $this->service->update($id, $request->validated());
        return redirect()->route('menu.index')->with('success','Berhasil merubah menu');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('menu.update');
        $this->service->delete($id);
        return redirect()->route('menu.index')->with('success','Berhasil menghapus menu');
    }

    public function dataMenus(Request $request)
    {
        Gate::authorize('menu.view');
        return response()->json($this->service->searchByName($request->except(['_token'])), 200);
    }

    public function dataPermissionGroups(Request $request)
    {
        Gate::authorize('menu.view');
        return response()->json($this->service->searchPermissionGroupByName($request->except(['_token'])), 200);
    }

    public function dataMenuGroups(Request $request)
    {
        Gate::authorize('menu.view');
        return response()->json($this->service->searchMenuGroupByName($request->except(['_token'])), 200);
    }
}

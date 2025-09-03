<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;

use App\DataTables\BaseDataTable;
use App\Services\DataTableSources\MenuDataTableSource;

use App\Services\Contracts\MenuServiceInterface;
use App\Services\Contracts\MenuGroupServiceInterface;
use App\Services\Contracts\PermissionGroupServiceInterface;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(
        MenuServiceInterface $menuService
    ){
        $this->menuService = $menuService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('menu.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuRequest $request)
    {
        $this->menuService->store($request->except(['_token']));
        // $this->menuService->clearSidebarMenuCache();
        return redirect()->route('menu.index')->with('success','Berhasil menambahkan menu baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(int|string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int|string $id)
    {
        $menu = $this->menuService->findMenuByIdUuid($id);
        return view('menu.edit',compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuRequest $request, int|string $id)
    {
        $this->menuService->update($id,$request->except(['_token','_method']));
        // $this->menuService->clearSidebarMenuCache();
        return redirect()->route('menu.index')->with('success','Berhasil merubah menu');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int|string $id)
    {
        $this->menuService->delete($id);
        return redirect()->route('menu.index')->with('success','Berhasil menghapus menu');
    }

    public function dataTable(Request $request)
    {
        return (new BaseDataTable(new MenuDataTableSource))->handle($request);
    }

    public function dataMenus(Request $request)
    {
        if($request->filled('search')){
            $filters['title'] = $request->input('search');
        }

        if($request->filled('ids')){
            $filters['uuid'] = ['in', (array)$request->input('ids')];
        }

        return response()->json($this->menuService->getAllMenu($filters)->map(function($item){
            return [
                'id'    => $item->uuid,
                'text'  => $item->nama,
            ];
        }), 200);
    }

    public function dataMenuGroups(Request $request, MenuGroupServiceInterface $menuGroupService)
    {
        if($request->filled('search')){
            $filters['title'] = $request->input('search');
        }

        if($request->filled('ids')){
            $filters['uuid'] = ['in', (array)$request->input('ids')];
        }
        return response()->json($menuGroupService->getAllMenuGroup($filters)->map(function($item){
            return [
                'id'    => $item->uuid,
                'text'  => $item->name,
            ];
        }), 200);
    }

    public function dataPermissionGroups(Request $request, PermissionGroupServiceInterface $permissionGroupService)
    {
        if($request->filled('search')){
            $filters['title'] = $request->input('search');
        }

        if($request->filled('ids')){
            $filters['uuid'] = ['in', (array)$request->input('ids')];
        }
        return response()->json($permissionGroupService->getAllPermissionGroup($filters)->map(function($item){
            return [
                'id'    => $item->uuid,
                'text'  => $item->name,
            ];
        }), 200);
    }
}

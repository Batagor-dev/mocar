<?php

namespace Admin\User\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

use Admin\User\Http\Requests\StoreUserRequest;
use Admin\User\Http\Requests\UpdateUserRequest;
use Admin\User\Http\Requests\ChangeRoleUserRequest;

use Admin\User\Interfaces\UserServiceInterface;
use Admin\User\DataTables\UserDataTable;

use Admin\Profile\Http\Requests\UpdateProfileUserRequest;
use Admin\Profile\Http\Requests\UpdatePhotoProfileRequest;
use Admin\Profile\Interfaces\ProfileServiceInterface;

use Admin\AccessControl\Interfaces\UserRoleServiceInterface;

class UserController extends Controller
{
    protected UserServiceInterface $service;
    protected UserRoleServiceInterface $userRoleService;
    public function __construct(UserServiceInterface $service, UserRoleServiceInterface $userRoleService) {
        $this->service = $service;
        $this->userRoleService = $userRoleService;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        Gate::authorize('user.view');
        return view('user::index');
    }

    public function dataTable(UserDataTable $dataTable)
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
                ->editColumn('email_verified_at', function ($row) {
                    return to_id_time($row->email_verified_at);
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
                        'icon'  => 'eye',
                        'route' => safe_route('user.show',['user' => $row->uuid]),
                        'title' => 'Detail Pengguna'.$row->username,
                        'class' => 'btn-success',
                    ],
                    [
                        'icon'  => 'edit',
                        'route' => safe_route('user.edit',['user' => $row->uuid]),
                        'title' => 'Edit Pengguna '.$row->username,
                        'class' => 'btn-secondary',
                        'permission'    => 'User Update',
                    ],
                    [
                        'icon'  => 'box',
                        'route' => safe_route('user.role.create',['user' => $row->uuid]),
                        'title' => 'Edit Peran Pengguna '.$row->username,
                        'class' => 'btn-info',
                        'permission' => 'User Role'
                    ]
                ],
                'DELETE'=> [
                    [
                        'icon'  => 'trash-2',
                        'route' => safe_route('user.destroy',['user' => $row->uuid]),
                        'title' => 'Hapus Pengguna '.$row->username,
                        'class' => 'btn-danger',
                        'permission' => 'User Delete'
                    ]
                ],
                'PATCH' => [
                    [
                        'route' => safe_route('user.status',['user' => $row->uuid]),
                        'title' => 'Status Pengguna '.$row->username,
                        'permission'    => 'User Status',
                        'options' => [
                            ['label' => 'Active', 'value' => 'Active'],
                            ['label' => 'Non Active', 'value' => 'Non Active'],
                            ['label' => 'Banned', 'value' => 'Banned'],
                            ['label' => 'Suspended', 'value' => 'Suspended'],
                        ],
                        'selected' => $row->status,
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
        Gate::authorize('user.create');
        return view('user::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreUserRequest $request
     * @return Renderable
     */
    public function store(StoreUserRequest $request)
    {
        Gate::authorize('user.create');
        $this->service->create($request->except(['_token']));
        return redirect()->route('user.index')->with('success','Berhasil menambahkan pengguna baru');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        Gate::authorize('user.view');
        $user = $this->service->findUserWithProfile($id);
        $action = route('user.profile',$user->uuid);
        $action_photo = route('user.photo',$user->uuid);
        $action_password = route('user.password',$user->uuid);
        return view('profile::index',compact('user','action', 'action_photo','action_password'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        Gate::authorize('user.update');
        $user = $this->service->find($id);
        return view('user::edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateUserRequest $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateUserRequest $request, $id)
    {
        Gate::authorize('user.update');
        $this->service->update($id, $request->except(['_token','_method']));
        return redirect()->route('user.index')->with('success','Berhasil merubah pengguna');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        Gate::authorize('user.delete');
        $this->service->delete($id);
        return redirect()->route('user.index')->with('success','Berhasil menghapus pengguna');
    }

    public function role_create($id)
    {
        Gate::authorize('user.role');
        $user       = $this->service->find($id);
        $userRoles  = $this->userRoleService->getRoleUuids($user);
        return view('user::role',compact('user', 'userRoles'));
    }

    public function role_store(ChangeRoleUserRequest $request, $id)
    {
        Gate::authorize('user.role');
        $user       = $this->service->find($id);
        $this->userRoleService->syncRoles($user, $request->validated());
        return redirect()->route('user.index')->with('success','Assign role berhasil');
    }

    public function role_data(Request $request)
    {
        Gate::authorize('user.role');
        return response()->json($this->service->searchRoleByName($request->except(['_token'])), 200);
    }

    public function profile(UpdateProfileUserRequest $request, $id)
    {
        Gate::authorize('user.update');
        $user_id = $this->service->find($id)->id;
        $this->service->update($user_id, $request->only(['username','email']));
        $this->service->updateProfile($user_id, $request->except(['_token','username','email']));
        return redirect()->route('user.show',$id)->with('success','Berhasil Update Profile User');
    }

    public function photo(UpdatePhotoProfileRequest $request, $id)
    {
        Gate::authorize('user.update');
        $this->service->updateProfile($id, $request->validated());
        return redirect()->route('user.show',$id)->with('success','Berhasil Update Photo Profile User');
    }

    public function change_password(Request $request, $id)
    {
        Gate::authorize('user.update');
        $this->service->updatePassword($id, $request->except(['_token','_method']));
        return redirect()->route('user.show',$id)->with('success','Berhasil Update Password');
    }

    public function status(Request $request, $id)
    {
        Gate::authorize('user.status');
        $this->service->update($id, $request->except('_token','_method'));
        return redirect()->route('user.index')->with('success','Pengguna Berhasil di '.$request->status);
    }
}

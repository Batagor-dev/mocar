<?php

namespace Admin\Profile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Admin\Profile\Http\Requests\UpdateProfileUserRequest;
use Admin\Profile\Interfaces\ProfileServiceInterface;
use Admin\Profile\Http\Requests\UpdatePhotoProfileRequest;

use Admin\User\Interfaces\UserServiceInterface;

class ProfileController extends Controller
{
    protected UserServiceInterface $service;

    public function __construct(UserServiceInterface $service) {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $user = $this->service->findUserWithProfile(auth()->user()->id);
        $action = route('profile.store');
        $action_photo = route('profile.photo');
        $action_password = route('profile.password');
        return view('profile::index',compact('user','action', 'action_photo','action_password'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('profile::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param UpdateProfileUserRequest $request
     * @return Renderable
     */
    public function store(UpdateProfileUserRequest $request)
    {
        $user_id = auth()->user()->id;
        $this->service->update($user_id, $request->only(['username','email']));
        $this->service->updateProfile($user_id, $request->except(['_token','username','email']));
        return redirect()->route('profile.index')->with('success','Berhasil Update Profile');
    }

    public function photo(UpdatePhotoProfileRequest $request)
    {
        $id = auth()->user()->id;
        $this->service->updateProfile($id, $request->validated());
        return redirect()->route('profile.index')->with('success','Berhasil Update Photo Profile User');
    }

    public function change_password(Request $request)
    {
        $id = auth()->user()->id;
        $this->service->updatePassword($id, $request->except(['_token','_method']));
        return redirect()->route('profile.index')->with('success','Berhasil Update Password');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('profile::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('profile::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}

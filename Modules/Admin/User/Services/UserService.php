<?php

namespace Admin\User\Services;

use App\Core\Services\BaseService;
use Admin\User\Interfaces\UserRepositoryInterface;
use Admin\User\Interfaces\UserServiceInterface;
use Admin\Profile\Interfaces\ProfileServiceInterface;
use Admin\Role\Interfaces\RoleServiceInterface;
use Illuminate\Support\Facades\Hash;
use App\Actions\Fortify\UpdateUserPassword;

class UserService extends BaseService implements UserServiceInterface
{
    protected ProfileServiceInterface $profileService;
    protected UpdateUserPassword $updateUserPassword;
    protected RoleServiceInterface $roleService;
    public function __construct(UserRepositoryInterface $repository, ProfileServiceInterface $profileService, UpdateUserPassword $updateUserPassword, RoleServiceInterface $roleService) {
        parent::__construct($repository);
        $this->profileService = $profileService;
        $this->updateUserPassword = $updateUserPassword;
        $this->roleService = $roleService;
    }

    /**
     * Hook sebelum menyimpan user baru
     */
    protected function beforeStore(array $data)
    {
        // Hash password jika ada
        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        }
        $data['email_verified_at']  = \Carbon\Carbon::now();
        $data['status']             = 'Active';
        return $data;
    }

    protected function afterStore($model, array $data)
    {
        $model->assignRole('User');
        return $model;
    }

    /**
     * Hook sebelum update user
     */
    protected function beforeUpdate(array $data, $id)
    {
        // Jika password disertakan
        if (isset($data['password'])) {
            if ($data['password'] || !is_null($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                // hapus password jika kosong, agar tidak update dengan blank
                unset($data['password_confirmation']);
                unset($data['password']);
            }
        }else{
            unset($data['password_confirmation']);
            unset($data['password']);
        }
        return $data;
    }

    public function getQueryDataTable()
    {
        $query = $this->repository->getQueryDataTable();
        return $query;
    }

    public function findUserWithProfile(int|string $id)
    {
        $user = $this->find($id);
        $user->setRelation('profile',$this->profileService->findProfileByUser($user->id));
        return $user;
    }

    public function updatePassword(int|string $id, $data)
    {
        $user = $this->find($id);
        $this->updateUserPassword->update($user, $data);
        return $user;
    }

    public function updateProfile(int|string $id, $data)
    {
        $user_id = $this->find($id)->id;
        return $this->profileService->updateProfileByUser($user_id, $data);
    }

    public function searchRoleByName(array $filters = [])
    {
        return $this->roleService->searchRoleByName($filters);
    }
}

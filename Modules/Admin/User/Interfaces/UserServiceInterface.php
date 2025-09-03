<?php

namespace Admin\User\Interfaces;

use App\Core\Contracts\BaseServiceInterface;

interface UserServiceInterface extends BaseServiceInterface
{
    public function getQueryDataTable();
    public function findUserWithProfile(int|string $id);
    public function updateProfile(int|string $id, $data);
    public function updatePassword(int|string $id, $data);
    public function searchRoleByName(array $filters = []);
}

<?php

namespace Admin\User\DataTables;

use App\Core\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Admin\User\Interfaces\UserServiceInterface;
use Admin\User\Models\User;

class UserDataTable extends BaseDataTable
{
    protected bool $useJoin;

    public function __construct(UserServiceInterface $userService)
    {
        parent::__construct($userService->getQueryDataTable());
    }

    protected function applyGlobalSearch($query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('users.username', 'like', "%{$search}%")
                ->orWhere('users.email', 'like', "%{$search}%")
                ->orWhere('users.status','like',"%{$search}%");
        });
    }

    protected array $columns = [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'responsivePriority' => 1],
        ['data' => 'username', 'name' => 'users.username', 'title' => 'Username','responsivePriority' => 1],
        ['data' => 'email', 'name' => 'users.email', 'title' => 'Email','responsivePriority' => 2],
        ['data' => 'status', 'name' => 'users.status', 'title' => 'Status','responsivePriority' => 2],
        ['data' => 'email_verified_at', 'name' => 'users.email_verified_at', 'title' => 'Verifikasi Email','responsivePriority' => 4],
        ['data' => 'created_at', 'name' => 'users.created_at', 'title' => 'Tanggal Dibuat','responsivePriority' => 4],
        ['data' => 'updated_at', 'name' => 'users.updated_at', 'title' => 'Tanggal Dirubah','responsivePriority' => 4],
    ];

    public function getColumns(): array
    {
        $cols = $this->columns;

        if(auth()->user()->canAny('User Update','User Status','User Role','User Delete')){
            $cols[] = ['data' => 'action', 'name' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false,'responsivePriority' => 1];
        }

        return $cols;
    }
}

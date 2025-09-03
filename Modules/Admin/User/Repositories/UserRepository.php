<?php

namespace Admin\User\Repositories;

use Admin\User\Interfaces\UserRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\User\Entities\Models\User;
use Illuminate\Support\Facades\DB;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $user){
        parent::__construct($user);
    }

    /**
     * Query untuk DataTable
     */
    public function getQueryDataTable()
    {
        $query = $this->query()
            ->select([
                'users.uuid',
                'users.username',
                'users.email',
                'users.status',
                'users.created_at',
                'users.updated_at',
                'users.email_verified_at',
            ]);
        return $query;
    }
}

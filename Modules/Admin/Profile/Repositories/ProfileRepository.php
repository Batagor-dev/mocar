<?php

namespace Admin\Profile\Repositories;

use Admin\Profile\Interfaces\ProfileRepositoryInterface;
use App\Core\Repositories\BaseRepository;
use Admin\Profile\Entities\Models\Profile;

class ProfileRepository extends BaseRepository implements ProfileRepositoryInterface
{
    public function __construct(Profile $profile){
        parent::__construct($profile);
    }

    public function findProfileByUser(int $userId)
    {
        return Profile::where('user_id',$userId)->first();
    }
}

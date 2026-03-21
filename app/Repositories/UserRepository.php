<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contract\UserRepositoryContract;

final class UserRepository extends BaseRepository implements UserRepositoryContract
{
    public function __construct(
        protected User $user
    )
    {
        parent::__construct($this->user);
    }
}
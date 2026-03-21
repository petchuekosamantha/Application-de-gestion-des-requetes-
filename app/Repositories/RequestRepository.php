<?php

namespace App\Repositories;

use App\Models\Request;
use App\Models\User;
use App\Repositories\Contract\UserRepositoryContract;

final class RequestRepository extends BaseRepository implements UserRepositoryContract
{
    public function __construct(
        protected Request $request
    )
    {
        parent::__construct($this->request);
    }
}
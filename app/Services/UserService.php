<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\Contract\UserRepositoryContract;
use App\Services\Contract\UserServiceContract;
use Illuminate\Database\Eloquent\Collection;

final class UserService implements UserServiceContract
{
    public function __construct(
        protected UserRepositoryContract $userRepository
    )
    {
    }

    public function get(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function getAll(): Collection
    {
        return $this->userRepository->findAll();
    }
   
    public function create(array $data = []): User
    {
        return $this->userRepository->create($data);
    }

    public function update(int $id, array $data = []): bool
    {
        return $this->userRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->userRepository->delete($id);
    }
}
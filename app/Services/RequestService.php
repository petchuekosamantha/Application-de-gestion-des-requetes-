<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Request;
use App\Repositories\Contract\RequestRepositoryContract;
use App\Services\Contract\RequestServiceContract;
use Illuminate\Database\Eloquent\Collection;

final class RequestService implements RequestServiceContract
{
    public function __construct(
        protected RequestRepositoryContract $requestRepository
    )
    {
    }

    public function get(int $id): ?Request
    {
        return $this->requestRepository->find($id);
    }

    public function getAll(): Collection
    {
        return $this->requestRepository->findAll();
    }
   
    public function create(array $data = []): Request
    {
        return $this->requestRepository->create($data);
    }

    public function update(int $id, array $data = []): bool
    {
        return $this->requestRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->requestRepository->delete($id);
    }
}
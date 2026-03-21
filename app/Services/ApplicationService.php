<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Application;
use App\Repositories\Contract\ApplicationRepositoryInterface;

use App\Repositories\Contract\ApplicationRepositoryContract;
use App\Services\Contract\ApplicationServiceContract;
use Illuminate\Database\Eloquent\Collection;


class ApplicationService 
{
    public function __construct(
        protected ApplicationRepositoryContract $applicationRepository
    )
    {
    }

    public function get(int $id): ?Application
    {
        return $this->applicationRepository->find($id);
    }

    public function getAll()
    {
        return Application::latest()->get();
    }
   
    public function create(array $data = []): Application
    {
        return $this->applicationRepository->create($data);
    }

    public function update(int $id, array $data = []): bool
    {
        return $this->applicationRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->applicationRepository->delete($id);
    }
}
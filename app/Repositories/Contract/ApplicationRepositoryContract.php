<?php

declare(strict_types=1);

namespace App\Repositories\Contract;

use App\Models\Application;
use Ramsey\Collection\Collection;

interface ApplicationRepositoryContract
{
   public function getAll(): Collection;
   public function find(int $id): ?Application;
   public function create(array $data): Application;
   public function update(int $id, array $data): bool;
   public function delete(int $id): bool;
}
<?php

namespace App\Repositories;

use App\Models\Application;
use App\Repositories\Contract\ApplicationRepositoryContract;
use App\Repositories\Contract\ApplicationRepositoryInterface;
use Ramsey\Collection\Collection;

class ApplicationRepository implements ApplicationRepositoryContract
{
    public function getAll():Collection
    {
       return Application::latest()->get(); 
    }
    public function find(int $id): ?Application
    {
        return Application ::find($id);
    }
    public function create(array $data): Application
    {
        return Application::create($data);
    }
    public function update(int $id, array $data):bool
    {
        return Application::where('id', $id)->update($data);
    }
    public function delete(int $id):bool
    {
        return Application::where('id', $id)->delete();
    }
}
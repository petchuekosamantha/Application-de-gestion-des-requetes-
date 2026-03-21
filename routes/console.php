<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// /**
//      * Find resource.
//      *
//      * @param int $id
//      * @return Model|null
//      */
//     public function find(int $id): ?Model;

//     /**
//      * Find all resources.
//      *
//      * @return Collection
//      */
//     public function findAll(): Collection;

//     /**
//      * Create new resource.
//      *
//      * @param array $data
//      * @return Model
//      */
//     public function create(array $data): Model;

//     /**
//      * Update existing resource.
//      *
//      * @param int $id
//      * @param array $data
//      * @return bool
//      */
//     public function update(int $id, array $data): bool;

//     /**
//      * Delete existing resource.
//      *
//      * @param int $id
//      * @return bool
//      */
//     public function delete(int $id): bool;

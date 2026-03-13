<?php

namespace App\Repositories\Interfaces;

interface PublisherRepositoryInterface
{
    public function all(array $filters = [], string $sortBy = 'id', string $sortDir = 'asc', int $perPage = 15);
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
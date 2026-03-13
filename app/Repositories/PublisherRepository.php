<?php

namespace App\Repositories;

use App\Models\Publisher;
use App\Repositories\Interfaces\PublisherRepositoryInterface;

class PublisherRepository implements PublisherRepositoryInterface
{
    public function __construct(protected Publisher $model)
    {
    }

    public function all(array $filters = [], string $sortBy = 'id', string $sortDir = 'asc', int $perPage = 15)
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $query->where('name', 'ilike', '%' . $filters['search'] . '%')
                ->orWhere('email', 'ilike', '%' . $filters['search'] . '%');
        }

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $record = $this->find($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->find($id)->delete();
    }
}
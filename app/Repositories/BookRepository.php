<?php

namespace App\Repositories;

use App\Models\Book;
use App\Repositories\Interfaces\BookRepositoryInterface;

class BookRepository implements BookRepositoryInterface
{
    public function __construct(protected Book $model)
    {
    }

    public function all(array $filters = [], string $sortBy = 'id', string $sortDir = 'asc', int $perPage = 15)
    {
        $query = $this->model->with(['author', 'publisher']);

        if (!empty($filters['search'])) {
            $query->where('title', 'ilike', '%' . $filters['search'] . '%')
                ->orWhere('isbn', 'ilike', '%' . $filters['search'] . '%');
        }
        if (!empty($filters['author_id'])) {
            $query->where('author_id', $filters['author_id']);
        }
        if (!empty($filters['publisher_id'])) {
            $query->where('publisher_id', $filters['publisher_id']);
        }

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function find(int $id)
    {
        return $this->model->with(['author', 'publisher'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data)->load(['author', 'publisher']);
    }

    public function update(int $id, array $data)
    {
        $record = $this->model->findOrFail($id);
        $record->update($data);
        return $record->fresh(['author', 'publisher']);
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }
}
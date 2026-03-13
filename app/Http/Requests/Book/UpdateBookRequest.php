<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'isbn' => ['sometimes', 'string', 'unique:books,isbn,' . $this->route('book'), 'max:20'],
            'description' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'author_id' => ['sometimes', 'exists:authors,id'],
            'publisher_id' => ['sometimes', 'exists:publishers,id'],
        ];
    }
}
<?php

namespace App\Livewire\Books;

use App\Services\ApiService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortBy = 'id';
    public string $sortDir = 'asc';
    public int $perPage = 10;
    public string $filterAuthor = '';
    public string $filterPublisher = '';

    public bool $showModal = false;
    public bool $editMode = false;
    public ?int $editingId = null;
    public array $form = [
        'title' => '',
        'isbn' => '',
        'description' => '',
        'published_at' => '',
        'price' => '',
        'stock' => '',
        'author_id' => '',
        'publisher_id' => '',
    ];

    protected array $rules = [
        'form.title' => 'required|string|max:255',
        'form.isbn' => 'required|string|max:20',
        'form.description' => 'nullable|string',
        'form.published_at' => 'nullable|date',
        'form.price' => 'nullable|numeric|min:0',
        'form.stock' => 'nullable|integer|min:0',
        'form.author_id' => 'required|integer|min:1',
        'form.publisher_id' => 'required|integer|min:1',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterAuthor(): void
    {
        $this->resetPage();
    }

    public function updatingFilterPublisher(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        $this->sortDir = ($this->sortBy === $field && $this->sortDir === 'asc') ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function openCreate(): void
    {
        $this->reset('form', 'editMode', 'editingId');
        $this->showModal = true;
    }

    public function openEdit(int $id, ApiService $api): void
    {
        $result = $api->get("books/{$id}");
        if ($redirect = $api->redirectIfUnauthorized($result)) {
            $this->redirect($redirect->getTargetUrl());
            return;
        }
        if (!$result['status'] || !$result['data']) {
            $this->addError('form', $result['message'] ?? 'Failed to load book.');
            return;
        }
        $book = $result['data'];
        $this->form = [
            'title' => $book['title'] ?? '',
            'isbn' => $book['isbn'] ?? '',
            'description' => $book['description'] ?? '',
            'published_at' => isset($book['published_at']) ? (\Carbon\Carbon::parse($book['published_at'])->format('Y-m-d')) : '',
            'price' => $book['price'] ?? '',
            'stock' => $book['stock'] ?? '',
            'author_id' => (string) ($book['author_id'] ?? ''),
            'publisher_id' => (string) ($book['publisher_id'] ?? ''),
        ];
        $this->editingId = $id;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save(ApiService $api): void
    {
        $this->validate();
        $payload = [
            'title' => $this->form['title'],
            'isbn' => $this->form['isbn'],
            'description' => $this->form['description'] ?: null,
            'published_at' => $this->form['published_at'] ?: null,
            'price' => $this->form['price'] !== '' ? (float) $this->form['price'] : 0,
            'stock' => $this->form['stock'] !== '' ? (int) $this->form['stock'] : 0,
            'author_id' => (int) $this->form['author_id'],
            'publisher_id' => (int) $this->form['publisher_id'],
        ];

        if ($this->editMode) {
            $result = $api->put("books/{$this->editingId}", $payload);
        } else {
            $result = $api->post('books', $payload);
        }

        if ($redirect = $api->redirectIfUnauthorized($result)) {
            $this->redirect($redirect->getTargetUrl());
            return;
        }
        if ($result['status']) {
            session()->flash('success', $result['message']);
            $this->showModal = false;
            $this->reset('form', 'editMode', 'editingId');
        } else {
            if (!empty($result['errors'])) {
                foreach ($result['errors'] as $field => $messages) {
                    $this->addError('form.' . $field, is_array($messages) ? $messages[0] : $messages);
                }
            } else {
                $this->addError('form', $result['message']);
            }
        }
    }

    public function delete(int $id, ApiService $api): void
    {
        $result = $api->delete("books/{$id}");
        if ($redirect = $api->redirectIfUnauthorized($result)) {
            $this->redirect($redirect->getTargetUrl());
            return;
        }
        if ($result['status']) {
            session()->flash('success', $result['message']);
        } else {
            session()->flash('error', $result['message']);
        }
    }

    public function render(ApiService $api)
    {
        if (!$api->isAuthenticated()) {
            return redirect()->route('login');
        }

        $booksResult = $api->get('books', [
            'search' => $this->search,
            'author_id' => $this->filterAuthor ?: null,
            'publisher_id' => $this->filterPublisher ?: null,
            'sort_by' => $this->sortBy,
            'sort_dir' => $this->sortDir,
            'per_page' => $this->perPage,
            'page' => $this->getPage(),
        ]);

        $books = [
            'data' => [],
            'current_page' => 1,
            'last_page' => 1,
            'per_page' => $this->perPage,
            'total' => 0,
            'prev_page_url' => null,
            'next_page_url' => null,
        ];

        if ($redirect = $api->redirectIfUnauthorized($booksResult)) {
            return $redirect;
        }
        if ($booksResult['status'] && is_array($booksResult['data'])) {
            $books = array_merge($books, $booksResult['data']);
            if (isset($booksResult['data']['data'])) {
                $books['data'] = $booksResult['data']['data'];
            }
        }

        // Load authors and publishers for filters and modal dropdowns
        $authors = [];
        $publishers = [];
        $authorsRes = $api->get('authors', ['per_page' => 500]);
        if ($redirect = $api->redirectIfUnauthorized($authorsRes)) {
            return $redirect;
        }
        if ($authorsRes['status'] && !empty($authorsRes['data']['data'])) {
            $authors = $authorsRes['data']['data'];
        }
        $publishersRes = $api->get('publishers', ['per_page' => 500]);
        if ($redirect = $api->redirectIfUnauthorized($publishersRes)) {
            return $redirect;
        }
        if ($publishersRes['status'] && !empty($publishersRes['data']['data'])) {
            $publishers = $publishersRes['data']['data'];
        }

        return view('livewire.books.index', [
            'books' => $books,
            'authors' => $authors,
            'publishers' => $publishers,
        ])->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\Authors;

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

    public bool $showModal = false;
    public bool $editMode = false;
    public ?int $editingId = null;
    public array $form = ['name' => '', 'email' => '', 'bio' => '', 'birth_date' => ''];

    protected array $rules = [
        'form.name' => 'required|string|max:255',
        'form.email' => 'nullable|email|max:255',
        'form.bio' => 'nullable|string',
        'form.birth_date' => 'nullable|date',
    ];

    public function updatingSearch(): void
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
        $result = $api->get("authors/{$id}");
        if ($redirect = $api->redirectIfUnauthorized($result)) {
            $this->redirect($redirect->getTargetUrl());
            return;
        }
        if (!$result['status'] || !$result['data']) {
            $this->addError('form', $result['message'] ?? 'Failed to load author.');
            return;
        }
        $author = $result['data'];
        $this->form = [
            'name' => $author['name'] ?? '',
            'email' => $author['email'] ?? '',
            'bio' => $author['bio'] ?? '',
            'birth_date' => isset($author['birth_date']) ? (\Carbon\Carbon::parse($author['birth_date'])->format('Y-m-d')) : '',
        ];
        $this->editingId = $id;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save(ApiService $api): void
    {
        $this->validate();
        $payload = array_filter($this->form);

        if ($this->editMode) {
            $result = $api->put("authors/{$this->editingId}", $payload);
        } else {
            $result = $api->post('authors', $payload);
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
        $result = $api->delete("authors/{$id}");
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

        $result = $api->get('authors', [
            'search' => $this->search,
            'sort_by' => $this->sortBy,
            'sort_dir' => $this->sortDir,
            'per_page' => $this->perPage,
            'page' => $this->getPage(),
        ]);

        $authors = [
            'data' => [],
            'current_page' => 1,
            'last_page' => 1,
            'per_page' => $this->perPage,
            'total' => 0,
            'prev_page_url' => null,
            'next_page_url' => null,
        ];

        if ($redirect = $api->redirectIfUnauthorized($result)) {
            return $redirect;
        }
        if ($result['status'] && is_array($result['data'])) {
            $authors = array_merge($authors, $result['data']);
            if (isset($result['data']['data'])) {
                $authors['data'] = $result['data']['data'];
            }
        }

        return view('livewire.authors.index', ['authors' => $authors])
            ->layout('layouts.app');
    }
}

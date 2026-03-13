<?php

namespace App\Livewire\Publishers;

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
    public array $form = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];

    protected array $rules = [
        'form.name' => 'required|string|max:255',
        'form.email' => 'nullable|email|max:255',
        'form.phone' => 'nullable|string|max:50',
        'form.address' => 'nullable|string',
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
        $result = $api->get("publishers/{$id}");
        if ($redirect = $api->redirectIfUnauthorized($result)) {
            $this->redirect($redirect->getTargetUrl());
            return;
        }
        if (!$result['status'] || !$result['data']) {
            $this->addError('form', $result['message'] ?? 'Failed to load publisher.');
            return;
        }
        $publisher = $result['data'];
        $this->form = [
            'name' => $publisher['name'] ?? '',
            'email' => $publisher['email'] ?? '',
            'phone' => $publisher['phone'] ?? '',
            'address' => $publisher['address'] ?? '',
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
            $result = $api->put("publishers/{$this->editingId}", $payload);
        } else {
            $result = $api->post('publishers', $payload);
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
        $result = $api->delete("publishers/{$id}");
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

        $result = $api->get('publishers', [
            'search' => $this->search,
            'sort_by' => $this->sortBy,
            'sort_dir' => $this->sortDir,
            'per_page' => $this->perPage,
            'page' => $this->getPage(),
        ]);

        $publishers = [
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
            $publishers = array_merge($publishers, $result['data']);
            if (isset($result['data']['data'])) {
                $publishers['data'] = $result['data']['data'];
            }
        }

        return view('livewire.publishers.index', ['publishers' => $publishers])
            ->layout('layouts.app');
    }
}

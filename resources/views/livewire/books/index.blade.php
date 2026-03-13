<div>
    <h1 style="font-size:1.8rem;font-weight:700;margin-bottom:1.5rem;color:#f1f5f9">📖 Books</h1>

    <div class="card" style="margin-bottom:1.5rem">
        <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;margin-bottom:1rem">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search books..."
                class="form-input" style="max-width:220px">
            <select wire:model.live="filterAuthor" class="form-input" style="width:auto;min-width:140px">
                <option value="">All Authors</option>
                @foreach($authors as $a)
                    <option value="{{ $a['id'] }}">{{ $a['name'] ?? '#' . $a['id'] }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterPublisher" class="form-input" style="width:auto;min-width:140px">
                <option value="">All Publishers</option>
                @foreach($publishers as $p)
                    <option value="{{ $p['id'] }}">{{ $p['name'] ?? '#' . $p['id'] }}</option>
                @endforeach
            </select>
            <select wire:model.live="perPage" class="form-input" style="width:auto">
                <option value="5">5 per page</option>
                <option value="10">10 per page</option>
                <option value="15">15 per page</option>
                <option value="25">25 per page</option>
            </select>
            <button type="button" wire:click="openCreate" class="btn btn-primary">+ Add Book</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th><a href="#" wire:click.prevent="sortBy('id')">ID</a></th>
                    <th><a href="#" wire:click.prevent="sortBy('title')">Title</a></th>
                    <th>ISBN</th>
                    <th>Author</th>
                    <th>Publisher</th>
                    <th>Price</th>
                    <th style="width:140px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books['data'] ?? [] as $book)
                    <tr>
                        <td>{{ $book['id'] ?? '' }}</td>
                        <td>{{ $book['title'] ?? '' }}</td>
                        <td>{{ $book['isbn'] ?? '—' }}</td>
                        <td>{{ $book['author']['name'] ?? '—' }}</td>
                        <td>{{ $book['publisher']['name'] ?? '—' }}</td>
                        <td>{{ isset($book['price']) ? number_format((float)$book['price'], 2) : '—' }}</td>
                        <td>
                            <button type="button" wire:click="openEdit({{ $book['id'] }})" class="btn btn-sm btn-primary" style="margin-right:.25rem">Edit</button>
                            <button type="button" wire:click="delete({{ $book['id'] }})" wire:confirm="Delete this book?" class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#94a3b8;padding:2rem">No books found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(($books['total'] ?? 0) > 0)
            <div class="pagination" style="margin-top:1rem">
                @if($books['prev_page_url'] ?? null)
                    <a href="#" wire:click.prevent="previousPage">Prev</a>
                @else
                    <span>Prev</span>
                @endif
                <span>Page {{ $books['current_page'] ?? 1 }} of {{ $books['last_page'] ?? 1 }} ({{ $books['total'] ?? 0 }} total)</span>
                @if($books['next_page_url'] ?? null)
                    <a href="#" wire:click.prevent="nextPage">Next</a>
                @else
                    <span>Next</span>
                @endif
            </div>
        @endif
    </div>

    @if($showModal)
        <div class="modal-overlay" wire:key="book-modal">
            <div class="modal" style="max-width:520px" wire:click.self="$set('showModal', false)">
                <h2 style="font-size:1.25rem;font-weight:600;color:#f1f5f9;margin-bottom:1.5rem">
                    {{ $editMode ? 'Edit Book' : 'Create Book' }}
                </h2>
                <form wire:submit="save">
                    <div style="margin-bottom:1rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Title *</label>
                        <input type="text" wire:model="form.title" class="form-input">
                        @error('form.title') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="margin-bottom:1rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">ISBN *</label>
                        <input type="text" wire:model="form.isbn" class="form-input">
                        @error('form.isbn') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">
                        <div>
                            <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Author *</label>
                            <select wire:model="form.author_id" class="form-input">
                                <option value="">Select author</option>
                                @foreach($authors as $a)
                                    <option value="{{ $a['id'] }}">{{ $a['name'] ?? '#' . $a['id'] }}</option>
                                @endforeach
                            </select>
                            @error('form.author_id') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Publisher *</label>
                            <select wire:model="form.publisher_id" class="form-input">
                                <option value="">Select publisher</option>
                                @foreach($publishers as $p)
                                    <option value="{{ $p['id'] }}">{{ $p['name'] ?? '#' . $p['id'] }}</option>
                                @endforeach
                            </select>
                            @error('form.publisher_id') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div style="margin-bottom:1rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Description</label>
                        <textarea wire:model="form.description" class="form-input" rows="2"></textarea>
                        @error('form.description') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1rem">
                        <div>
                            <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Published date</label>
                            <input type="date" wire:model="form.published_at" class="form-input">
                            @error('form.published_at') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Price</label>
                            <input type="number" step="0.01" min="0" wire:model="form.price" class="form-input">
                            @error('form.price') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Stock</label>
                            <input type="number" min="0" wire:model="form.stock" class="form-input">
                            @error('form.stock') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div style="display:flex;gap:.5rem;justify-content:flex-end;margin-top:1.5rem">
                        <button type="button" class="btn" style="background:#334155;color:#94a3b8" wire:click="$set('showModal', false)">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $editMode ? 'Update' : 'Create' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

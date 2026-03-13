<div>
    <h1 style="font-size:1.8rem;font-weight:700;margin-bottom:1.5rem;color:#f1f5f9">✍️ Authors</h1>

    <div class="card" style="margin-bottom:1.5rem">
        <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;margin-bottom:1rem">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or email..."
                class="form-input" style="max-width:280px">
            <select wire:model.live="perPage" class="form-input" style="width:auto">
                <option value="5">5 per page</option>
                <option value="10">10 per page</option>
                <option value="15">15 per page</option>
                <option value="25">25 per page</option>
            </select>
            <button type="button" wire:click="openCreate" class="btn btn-primary">+ Add Author</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th><a href="#" wire:click.prevent="sortBy('id')">ID</a></th>
                    <th><a href="#" wire:click.prevent="sortBy('name')">Name</a></th>
                    <th>Email</th>
                    <th>Birth Date</th>
                    <th style="width:140px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($authors['data'] ?? [] as $author)
                    <tr>
                        <td>{{ $author['id'] ?? '' }}</td>
                        <td>{{ $author['name'] ?? '' }}</td>
                        <td>{{ $author['email'] ?? '—' }}</td>
                        <td>{{ isset($author['birth_date']) ? \Carbon\Carbon::parse($author['birth_date'])->format('M d, Y') : '—' }}</td>
                        <td>
                            <button type="button" wire:click="openEdit({{ $author['id'] }})" class="btn btn-sm btn-primary" style="margin-right:.25rem">Edit</button>
                            <button type="button" wire:click="delete({{ $author['id'] }})" wire:confirm="Delete this author?" class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem">No authors found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(($authors['total'] ?? 0) > 0)
            <div class="pagination" style="margin-top:1rem">
                @if($authors['prev_page_url'] ?? null)
                    <a href="#" wire:click.prevent="previousPage">Prev</a>
                @else
                    <span>Prev</span>
                @endif
                <span>Page {{ $authors['current_page'] ?? 1 }} of {{ $authors['last_page'] ?? 1 }} ({{ $authors['total'] ?? 0 }} total)</span>
                @if($authors['next_page_url'] ?? null)
                    <a href="#" wire:click.prevent="nextPage">Next</a>
                @else
                    <span>Next</span>
                @endif
            </div>
        @endif
    </div>

    @if($showModal)
        <div class="modal-overlay" wire:key="author-modal">
            <div class="modal" wire:click.self="$set('showModal', false)">
                <h2 style="font-size:1.25rem;font-weight:600;color:#f1f5f9;margin-bottom:1.5rem">
                    {{ $editMode ? 'Edit Author' : 'Create Author' }}
                </h2>
                <form wire:submit="save">
                    <div style="margin-bottom:1rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Name *</label>
                        <input type="text" wire:model="form.name" class="form-input">
                        @error('form.name') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="margin-bottom:1rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Email</label>
                        <input type="email" wire:model="form.email" class="form-input">
                        @error('form.email') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="margin-bottom:1rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Bio</label>
                        <textarea wire:model="form.bio" class="form-input" rows="3"></textarea>
                        @error('form.bio') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="margin-bottom:1.5rem">
                        <label style="display:block;margin-bottom:.35rem;color:#94a3b8;font-size:.9rem">Birth Date</label>
                        <input type="date" wire:model="form.birth_date" class="form-input">
                        @error('form.birth_date') <p class="error-text" style="color:#f87171;font-size:.85rem;margin-top:.25rem">{{ $message }}</p> @enderror
                    </div>
                    <div style="display:flex;gap:.5rem;justify-content:flex-end">
                        <button type="button" class="btn" style="background:#334155;color:#94a3b8" wire:click="$set('showModal', false)">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $editMode ? 'Update' : 'Create' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

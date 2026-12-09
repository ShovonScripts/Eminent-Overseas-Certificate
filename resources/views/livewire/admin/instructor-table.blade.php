<div class="card">
    <div class="toolbar">
        <div style="position: relative;">
            <input class="input" type="search" wire:model.live.debounce.300ms="search"
                   placeholder="Search instructor name or email..."
                   style="min-width: 300px; padding-left: 36px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </div>
        @if ($search !== '')
            <button type="button" class="btn btn-ghost btn-sm" wire:click="clearSearch">Clear</button>
        @endif
        <div class="spacer"></div>
        <span class="badge badge-info">{{ $instructors->total() }} instructor{{ $instructors->total() === 1 ? '' : 's' }}</span>
    </div>

    @if ($instructors->isEmpty())
        <div class="empty">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px;">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>
            <strong>No instructors found</strong>
            <p class="text-muted" style="margin-bottom: 16px;">Add teaching instructors so their signatures appear on issued certificates.</p>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.instructors.create') }}">Add First Instructor</a>
        </div>
    @else
        <div class="table-wrap" style="border: none; border-radius: 0;">
            <table class="table">
                <thead>
                <tr>
                    <th>Instructor</th>
                    <th>Professional Title</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="num">Signed Certificates</th>
                    <th class="actions">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($instructors as $instructor)
                    <tr wire:key="inst-{{ $instructor->id }}">
                        <td>
                            <strong style="color: #0F172A;">{{ $instructor->name }}</strong>
                        </td>
                        <td>{{ $instructor->title }}</td>
                        <td class="text-muted">{{ $instructor->email ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $instructor->is_active ? 'badge-issued' : 'badge-draft' }}">
                                {{ $instructor->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="num">
                            <span class="badge badge-muted">{{ $instructor->certificates_count }}</span>
                        </td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="{{ route('admin.instructors.edit', $instructor) }}">Edit</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $instructors->links() }}
        </div>
    @endif
</div>

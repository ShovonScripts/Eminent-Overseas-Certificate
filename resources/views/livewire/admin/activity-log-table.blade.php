<div>
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Admin Activity Log</h2>
                <p>Immutable audit trail of all staff and system administrator operations</p>
            </div>
            <div class="flex items-center gap-2" style="flex-wrap: wrap;">
                <select class="select" wire:model.live="action" aria-label="Filter by action" style="min-width: 160px;">
                    <option value="">All operations</option>
                    <option value="created">Created</option>
                    <option value="updated">Updated</option>
                    <option value="deleted">Deleted</option>
                    <option value="issued">Issued</option>
                    <option value="revoked">Revoked</option>
                    <option value="imported">Imported</option>
                    <option value="settings_changed">Settings Changed</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                </select>
                <span class="badge badge-muted">{{ $logs->total() }} recorded events</span>
            </div>
        </div>

        @if ($logs->isEmpty())
            <div class="empty">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px;">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                    <path d="M3 3v5h5"/>
                    <path d="M12 7v5l4 2"/>
                </svg>
                <strong>No administrative activity recorded yet</strong>
                <p class="text-muted">Staff actions such as creating, updating, issuing and revoking certificates will be tracked here.</p>
            </div>
        @else
            <div class="table-wrap" style="border: none; border-radius: 0;">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Operation</th>
                        <th>Target Model</th>
                        <th class="actions">Details</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($logs as $log)
                        <tr wire:key="alog-{{ $log->id }}">
                            <td class="text-muted" style="font-size: var(--text-xs); white-space: nowrap;">
                                {{ $log->created_at->diffForHumans() }}
                                <div class="cell-sub">{{ $log->created_at->format('Y-m-d H:i:s') }}</div>
                            </td>
                            <td>
                                <strong style="color: #0F172A;">{{ $log->user?->name ?? 'System' }}</strong>
                                <div class="cell-sub">{{ $log->user?->email ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $log->actionColor() }}">{{ $log->action }}</span>
                            </td>
                            <td>
                                @if ($log->model_type)
                                    <div class="mono" style="font-weight: 600; color: #1E3A8A;">{{ class_basename($log->model_type) }}</div>
                                    @if ($log->model_id)
                                        <div class="cell-sub mono">#{{ $log->model_id }}</div>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="actions">
                                <button type="button" class="btn btn-secondary btn-sm" wire:click="inspectLog({{ $log->id }})">
                                    View Payload
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    @if ($selectedLog)
        <div class="modal-overlay open" wire:click.self="closeModal">
            <div class="modal">
                <div class="modal-head">
                    <h3>Activity Event Details</h3>
                    <button type="button" class="modal-close" wire:click="closeModal" aria-label="Close modal">&times;</button>
                </div>
                <div class="modal-body">
                    <dl class="detail-grid">
                        <dt>Action</dt>
                        <dd><span class="badge badge-{{ $selectedLog->actionColor() }}">{{ $selectedLog->action }}</span></dd>
                        <dt>User</dt>
                        <dd><strong>{{ $selectedLog->user?->name ?? 'System' }}</strong> <span class="text-muted">({{ $selectedLog->user?->email ?? '—' }})</span></dd>
                        <dt>Timestamp</dt>
                        <dd>{{ $selectedLog->created_at?->format('Y-m-d H:i:s') }}</dd>
                        <dt>IP Address</dt>
                        <dd class="mono">{{ $selectedLog->ip_address ?? '—' }}</dd>
                        <dt>User Agent</dt>
                        <dd class="text-muted" style="font-size: 11px; word-break: break-all;">{{ $selectedLog->user_agent ?? '—' }}</dd>
                        @if ($selectedLog->model_type)
                            <dt>Target</dt>
                            <dd><strong>{{ $selectedLog->model_type }}</strong> #{{ $selectedLog->model_id ?? '—' }}</dd>
                        @endif
                        @if ($selectedLog->old_values)
                            <dt>Previous State</dt>
                            <dd><pre style="font-size: 11px; max-height: 180px; overflow: auto; border-radius: 8px;">{{ json_encode($selectedLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></dd>
                        @endif
                        @if ($selectedLog->new_values)
                            <dt>New State</dt>
                            <dd><pre style="font-size: 11px; max-height: 180px; overflow: auto; border-radius: 8px;">{{ json_encode($selectedLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    @endif
</div>

<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityLogTable extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $action = '';

    public ?int $selectedLogId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('viewAny', User::class), 403);
    }

    public function setAction(string $action): void
    {
        $this->action = $action;
        $this->resetPage();
    }

    public function inspectLog(int $logId): void
    {
        abort_unless(auth()->user()?->can('viewAny', User::class), 403);
        $this->selectedLogId = $logId;
    }

    public function closeModal(): void
    {
        $this->selectedLogId = null;
    }

    public function render(): View
    {
        $logs = AdminActivityLog::with('user')
            ->when($this->action !== '', fn ($query) => $query->where('action', $this->action))
            ->latest()
            ->paginate(30);

        $selectedLog = $this->selectedLogId
            ? AdminActivityLog::with('user')->find($this->selectedLogId)
            : null;

        return view('livewire.admin.activity-log-table', [
            'logs' => $logs,
            'selectedLog' => $selectedLog,
        ]);
    }
}

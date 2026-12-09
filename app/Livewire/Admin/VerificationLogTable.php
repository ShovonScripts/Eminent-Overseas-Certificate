<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\VerificationLog;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class VerificationLogTable extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $result = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setResult(string $result): void
    {
        $this->result = $result;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->result = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $search = trim($this->search);
        $allowed = ['valid', 'revoked', 'not_found'];
        $activeResult = in_array($this->result, $allowed, true) ? $this->result : '';

        $logs = VerificationLog::query()
            ->with('certificate:id,certificate_no,student_name_en')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('code_tried', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhereHas('certificate', function ($query) use ($search): void {
                            $query->where('certificate_no', 'like', "%{$search}%");
                        });
                });
            })
            ->when($activeResult !== '', fn ($query) => $query->where('result', $activeResult))
            ->latest('id')
            ->paginate(30);

        return view('livewire.admin.verification-log-table', [
            'logs' => $logs,
            'activeResult' => $activeResult,
            'counts' => [
                'valid' => VerificationLog::where('result', 'valid')->count(),
                'revoked' => VerificationLog::where('result', 'revoked')->count(),
                'not_found' => VerificationLog::where('result', 'not_found')->count(),
            ],
        ]);
    }
}

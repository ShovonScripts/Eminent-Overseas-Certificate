<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\CertificateStatus;
use App\Models\Certificate;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CertificateTable extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->status = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $search = trim($this->search);
        $statusEnum = CertificateStatus::tryFrom($this->status);

        $certificates = Certificate::query()
            ->with(['course:id,name_en,level_code'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('certificate_no', 'like', "%{$search}%")
                        ->orWhere('verification_code', 'like', "%{$search}%")
                        ->orWhere('student_name_en', 'like', "%{$search}%");
                });
            })
            ->when($statusEnum, fn ($query) => $query->where('status', $statusEnum))
            ->latest('id')
            ->paginate(15);

        return view('livewire.admin.certificate-table', [
            'certificates' => $certificates,
            'activeStatus' => $statusEnum,
            'counts' => [
                'all' => Certificate::count(),
                'draft' => Certificate::where('status', CertificateStatus::Draft)->count(),
                'issued' => Certificate::where('status', CertificateStatus::Issued)->count(),
                'revoked' => Certificate::where('status', CertificateStatus::Revoked)->count(),
            ],
        ]);
    }
}

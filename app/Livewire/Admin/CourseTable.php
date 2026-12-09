<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CourseTable extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $search = trim($this->search);

        $courses = Course::query()
            ->withCount('certificates')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name_en', 'like', "%{$search}%")
                        ->orWhere('name_ja', 'like', "%{$search}%")
                        ->orWhere('level_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('level_code')
            ->paginate(15);

        return view('livewire.admin.course-table', [
            'courses' => $courses,
        ]);
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class TestimonialTable extends Component
{
    use WithPagination;

    public string $status = '';

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function approve(int $id): void
    {
        Testimonial::whereKey($id)->update(['status' => 'approved', 'is_active' => true]);
    }

    public function reject(int $id): void
    {
        Testimonial::whereKey($id)->update(['status' => 'rejected', 'is_active' => false]);
    }

    public function toggle(int $id): void
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['is_active' => ! $testimonial->is_active]);
    }

    public function remove(int $id): void
    {
        Testimonial::whereKey($id)->delete();
    }

    public function render(): View
    {
        return view('livewire.admin.testimonial-table', [
            'testimonials' => Testimonial::query()
                ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
                ->latest('id')
                ->paginate(10),
        ]);
    }
}

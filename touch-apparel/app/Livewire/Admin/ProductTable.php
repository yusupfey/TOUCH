<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class ProductTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = '';

    public int $perPage = 10;

    public ?int $confirmingDelete = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category']);
        $this->resetPage();
    }

    public function toggleFeatured(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_featured' => ! $product->is_featured]);
    }

    public function toggleActive(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => ! $product->is_active]);
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmingDelete = $id;
    }

    public function delete(): void
    {
        if ($this->confirmingDelete) {
            // Arsipkan, jangan hapus permanen.
            Product::whereKey($this->confirmingDelete)->update(['is_active' => false]);
        }

        $this->confirmingDelete = null;
    }

    public function render(): View
    {
        $products = Product::query()
            ->with('category')
            ->when($this->search !== '', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->when($this->category !== '', fn ($query) => $query->where('category_id', $this->category))
            ->latest('id')
            ->paginate($this->perPage);

        return view('livewire.admin.product-table', [
            'products' => $products,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }
}

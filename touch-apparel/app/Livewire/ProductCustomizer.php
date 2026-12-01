<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductCustomizer extends Component
{
    use WithFileUploads;

    public Product $product;

    public int $quantity = 1;

    /** @var array<int, array{size: string, values: array<string, array<int, mixed>>}> */
    public array $units = [];

    /** @var array<string, array{label: string, position: string, kind: string, count: int}> */
    public array $definitions = [];

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->definitions = $this->buildDefinitions();
        $this->syncUnits();
    }

    public function updatedQuantity($value = null): void
    {
        // Nilai sudah di-update Livewire sebelum hook ini dipanggil.
        $this->syncUnits();
    }

    /**
     * Unit baru otomatis menyalin isian unit pertama.
     * Unit yang sudah ada tetap mempertahankan editannya.
     */
    private function syncUnits(): void
    {
        $template = $this->units[0] ?? $this->emptyUnit();
        $units = [];

        for ($i = 0; $i < $this->quantity; $i++) {
            $units[$i] = $this->units[$i] ?? $template;
        }

        $this->units = $units;
    }

    /** @return array{size: string, values: array<string, array<int, mixed>>} */
    private function emptyUnit(): array
    {
        $values = [];

        foreach ($this->definitions as $key => $definition) {
            $values[$key] = array_fill(0, $definition['count'], null);
        }

        return [
            'size' => $this->product->sizes[0] ?? '',
            'values' => $values,
        ];
    }

    /** @return array<string, array{label: string, position: string, kind: string, count: int}> */
    private function buildDefinitions(): array
    {
        $definitions = [];

        foreach ($this->product->customization ?? [] as $key => $item) {
            // Admin hanya menyimpan slot yang dicentang, jadi kunci
            // 'enabled' boleh tidak ada dan dianggap aktif.
            if (array_key_exists('enabled', $item) && ! $item['enabled']) {
                continue;
            }

            $definitions[$key] = [
                'label' => $item['label'] ?? $key,
                'position' => $item['position'] ?? '',
                'kind' => $item['kind'] ?? 'text',
                'count' => max(1, (int) ($item['count'] ?? 1)),
            ];
        }

        return $definitions;
    }

    public function addToCart(): void
    {
        $sizes = $this->product->sizes ?? [];

        $rules = $sizes
            ? ['units.*.size' => ['required', 'string', Rule::in($sizes)]]
            : ['units.*.size' => ['nullable', 'string']];

        $this->validate($rules);

        abort_if(auth()->guest(), 401, 'Silakan masuk terlebih dahulu.');

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        foreach ($this->units as $unit) {
            $values = [];

            foreach ($this->definitions as $key => $definition) {
                $fieldValues = [];

                for ($index = 0; $index < $definition['count']; $index++) {
                    $value = $unit['values'][$key][$index] ?? null;

                    if ($definition['kind'] === 'image' && is_object($value)) {
                        $extension = strtolower($value->getClientOriginalExtension());

                        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                            $this->addError('units.'.$key, 'Format gambar tidak didukung.');

                            return;
                        }

                        $value = '/storage/'.$value->store('customizations', 'public');
                    }

                    $fieldValues[] = $value;
                }

                $values[$key] = $fieldValues;
            }

            // Satu baris = satu unit agar tiap punggung bisa berbeda.
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $this->product->id,
                'quantity' => 1,
                'custom_data' => [
                    'size' => $unit['size'],
                    'values' => $values,
                ],
            ]);
        }

        session()->flash('status', $this->quantity.' unit berhasil ditambahkan ke keranjang.');
        $this->redirectRoute('member.cart.index');
    }

    public function render(): View
    {
        return view('livewire.product-customizer');
    }
}

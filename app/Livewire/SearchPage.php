<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Flower;

class SearchPage extends Component
{
    public $q = '';

    // hasil search
    public $flowers;

    // modal + cart
    public $showModal = false;
    public $selectedFlower = null;
    public $qty = 1;

    protected $queryString = [
        'q' => ['except' => '']
    ];

    public function render()
    {
        if (trim($this->q) === '') {
            $this->flowers = collect();
        } else {
            $this->flowers = Flower::where(function ($query) {
                $query->where('name', 'like', '%' . $this->q . '%')
                    ->orWhere('description', 'like', '%' . $this->q . '%')
                    ->orWhereHas('category', function ($q) {
                        $q->where('name', 'like', '%' . $this->q . '%');
                    });
            })->where('is_active', true)->get();
        }

        return view('livewire.search-page')
            ->layout('layouts.searchpage');
    }

    /* =====================
        MODAL
    ===================== */
    public function openProduct($flowerId)
    {
        $this->selectedFlower = Flower::with('category')->findOrFail($flowerId);
        $this->qty = 1;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedFlower = null;
    }

    /* =====================
        QTY
    ===================== */
    public function increaseQty()
    {
        if ($this->qty < $this->selectedFlower->stock) {
            $this->qty++;
        }
    }

    public function decreaseQty()
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    /* =====================
        ADD TO CART
    ===================== */
    public function confirmAdd()
    {
        if (!$this->selectedFlower) return;

        $cart = auth()->user()->cart()->firstOrCreate([]);

        $item = $cart->items()
            ->where('flower_id', $this->selectedFlower->id)
            ->first();

        if ($item) {
            $item->increment('quantity', $this->qty);
        } else {
            $cart->items()->create([
                'flower_id' => $this->selectedFlower->id,
                'quantity' => $this->qty,
            ]);
        }

        $this->closeModal();

        $this->dispatch('cartUpdated');
        $this->dispatch('toast', message: 'Berhasil masuk keranjang');
    }
}

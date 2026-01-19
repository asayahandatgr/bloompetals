<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Flower;

class Favorite extends Component
{
    public $favorites = [];

    // MODAL
    public $showModal = false;
    public $selectedFlower = null;
    public $qty = 1;

    public function mount()
    {
        $this->loadFavorites();
    }

    public function loadFavorites()
    {
        $this->favorites = auth()->user()
            ->favorites()
            ->with('flower')
            ->latest()
            ->get();
    }

    /* =========================
       OPEN PRODUCT (MODAL)
    ========================== */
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
        $this->qty = 1;
    }

    /* =========================
       QTY CONTROL
    ========================== */
    public function increaseQty()
    {
        if ($this->selectedFlower && $this->qty < $this->selectedFlower->stock) {
            $this->qty++;
        }
    }

    public function decreaseQty()
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    /* =========================
       ADD TO CART
    ========================== */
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

        // reset & close modal
        $this->closeModal();

        // update cart badge (punya kamu)
        $this->dispatch('cartUpdated');

        // 🔥 TOAST
        $this->dispatch('toast', message: 'Berhasil masuk keranjang');
    }


    /* =========================
       REMOVE FAVORITE
    ========================== */
    public function remove($favoriteId)
    {
        auth()->user()->favorites()->where('id', $favoriteId)->delete();
        $this->loadFavorites();
    }

    /* =========================
       RENDER
    ========================== */
    public function render()
    {
        return view('livewire.favorite', [
            'favorites' => $this->favorites
        ])->layout('layouts.favorite');
    }
}

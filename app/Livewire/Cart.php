<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Cart extends Component
{
    public $items;
    public $selected = []; // [item_id => bool]

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $cart = Auth::user()->cart()->firstOrCreate([]);
        $this->items = $cart->items()->with('flower')->get();

        // default: semua item TERPILIH
        foreach ($this->items as $item) {
            if (!array_key_exists($item->id, $this->selected)) {
                $this->selected[$item->id] = true;
            }
        }
    }

    public function incrementQty($itemId)
    {
        $item = Auth::user()->cart->items()->find($itemId);
        $item->increment('quantity');
        $this->loadCart();
    }

    public function decrementQty($itemId)
    {
        $item = Auth::user()->cart->items()->find($itemId);

        if ($item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $item->delete();
            unset($this->selected[$itemId]); // ❗ penting
        }

        $this->loadCart();
    }

    /* =========================
        FIX UTAMA DI SINI
    ========================= */

    public function checkout()
    {
        $selectedItemIds = collect($this->selected)
            ->filter(fn ($value) => $value === true) // ✅ STRICT
            ->keys()
            ->values()
            ->toArray();

        if (empty($selectedItemIds)) {
            return;
        }

        session([
            'checkout_items' => $selectedItemIds
        ]);

        return redirect()->route('checkout');
    }

    /* ========================= */

    public function getSelectedTotalProperty()
    {
        return $this->items->sum(function ($item) {
            return ($this->selected[$item->id] ?? false)
                ? $item->quantity * $item->flower->price
                : 0;
        });
    }

    public function getSelectedCountProperty()
    {
        return collect($this->selected)
            ->filter(fn ($v) => $v === true)
            ->count();
    }

    public function render()
    {
        return view('livewire.cart')->layout('layouts.cart');
    }
}

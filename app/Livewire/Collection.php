<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Flower;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class Collection extends Component
{
    /* ================================
        DATA
    ================================ */
    public $flowers;
    public $categories;
    public $activeCategory = null;

    /* ================================
        MODAL + CART
    ================================ */
    public $showModal = false;
    public $selectedFlower = null;
    public $qty = 1;

    public function mount()
    {
        $this->categories = Category::all();
        $this->loadFlowers();
    }

    public function render()
    {
        return view('livewire.collection')
            ->layout('layouts.favorite');
    }

    /* ================================
        LOAD & FILTER FLOWERS
    ================================ */
    public function loadFlowers()
    {
        $query = Flower::where('is_active', true);

        if ($this->activeCategory) {
            $query->where('category_id', $this->activeCategory);
        }

        $this->flowers = $query->get();
    }

    public function selectCategory($categoryId)
    {
        $this->activeCategory = $categoryId;
        $this->loadFlowers();
    }

    public function clearCategory()
    {
        $this->activeCategory = null;
        $this->loadFlowers();
    }

    /* ================================
        PRODUCT MODAL
    ================================ */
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

    /* ================================
        QUANTITY
    ================================ */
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

    /*ADD TO CART*/
    public function confirmAdd()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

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

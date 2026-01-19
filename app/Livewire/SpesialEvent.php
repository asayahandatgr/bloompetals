<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Flower;
use Illuminate\Support\Facades\Auth;

class SpesialEvent extends Component
{
    /* ==============================
        EVENT INFO
    ============================== */
    public string $eventType;
    public string $eventTitle;

    /* ==============================
        MODAL + CART
    ============================== */
    public bool $showModal = false;
    public ?Flower $selectedFlower = null;
    public int $qty = 1;

    public function mount(string $event)
    {
        $this->eventType = $event;

        // Judul biar manusiawi
        $this->eventTitle = match ($event) {
            'valentine'   => 'Valentine Special 💕',
            'birthday'    => 'Birthday Moments 🎂',
            'graduation'  => 'Graduation Flowers 🎓',
            'mothers-day' => "Mother’s Day 🌷",
            'wedding'     => 'Wedding Collection 💍',
            default       => 'Special Event'
        };
    }

    /* ==============================
        PRODUCT MODAL
    ============================== */
    public function openProduct(int $flowerId): void
    {
        $this->selectedFlower = Flower::where('event_type', $this->eventType)
            ->where('is_active', true)
            ->findOrFail($flowerId);

        $this->qty = 1;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selectedFlower = null;
    }

    /* ==============================
        QUANTITY
    ============================== */
    public function increaseQty(): void
    {
        if ($this->selectedFlower && $this->qty < $this->selectedFlower->stock) {
            $this->qty++;
        }
    }

    public function decreaseQty(): void
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    /* ==============================
        ADD TO CART
    ============================== */
    public function confirmAdd()
    {
        // 🚨 belum login? stop sok jago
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
                'quantity'  => $this->qty,
            ]);
        }

        $this->closeModal();

        // update badge cart
        $this->dispatch('cartUpdated');

        // toast notif
        $this->dispatch('toast', message: 'Berhasil masuk keranjang');
    }

    /* ==============================
        RENDER
    ============================== */
    public function render()
    {
        return view('livewire.spesial-event', [
            'flowers' => Flower::where('event_type', $this->eventType)
                ->where('is_active', true)
                ->get()
        ])->layout('layouts.spesial-event');
    }
}

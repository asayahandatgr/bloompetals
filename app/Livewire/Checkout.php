<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class Checkout extends Component
{
    public $items;
    public $total = 0;

    public function mount()
    {
        $itemIds = session('checkout_items');

        // kalau session kosong / user buka langsung
        if (!$itemIds || !is_array($itemIds)) {
            return redirect()->route('cart');
        }

        $this->items = Auth::user()
            ->cart
            ->items()
            ->whereIn('id', $itemIds)
            ->with('flower')
            ->get();

        if ($this->items->isEmpty()) {
            return redirect()->route('cart');
        }

        $this->total = $this->items->sum(fn ($item) =>
            $item->quantity * $item->flower->price
        );
    }

    public function placeOrder()
    {
        if ($this->items->isEmpty()) {
            return;
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_code' => 'BP-' . now()->timestamp,
            'total_amount' => $this->total,
            'status' => 'pending',
        ]);

        foreach ($this->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'flower_id' => $item->flower_id,
                'quantity' => $item->quantity,
                'price' => $item->flower->price,
            ]);
        }

        // 🔥 HAPUS CUMA ITEM YANG DICHECKOUT
        Auth::user()
            ->cart
            ->items()
            ->whereIn('id', $this->items->pluck('id'))
            ->delete();

        // bersihin session
        session()->forget('checkout_items');

        return redirect()->route('payment', $order->id);
    }

    public function render()
    {
        return view('livewire.checkout')->layout('layouts.checkout');
    }
}

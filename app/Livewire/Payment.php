<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class Payment extends Component
{
    public Order $order;

    public function mount(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $this->order = Order::with(['items.flower'])->findOrFail($order->id);
    }

    public function render()
    {
        return view('livewire.payment')->layout('layouts.payment');
    }

    public function markAsPaid()
    {
        if ($this->order->status !== 'pending') return;

        $this->order->update(['status' => 'paid']);
        $this->order->refresh();

        // $this->dispatch('toast', [
        //     'message' => 'Pembayaran berhasil 🎉'
        // ]);
    }


}

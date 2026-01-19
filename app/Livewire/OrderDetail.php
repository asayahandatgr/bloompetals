<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderDetail extends Component
{
    public Order $order;

    public function mount(Order $order)
    {
        // Security check
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Load relasi
        $this->order = $order->load('items.flower');
    }

    public function render()
    {
        return view('livewire.order-detail')
            ->layout('layouts.order-detail');
    }
}

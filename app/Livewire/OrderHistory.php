<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderHistory extends Component
{
    public function render()
    {
        return view('livewire.order-history', [
            'orders' => Order::where('user_id', Auth::id())
                ->latest()
                ->get()
        ])->layout('layouts.order-history');
    }
}

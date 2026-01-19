<?php

namespace Database\Seeders;

use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $flower = Flower::first();

        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'BP-SEED-001',
            'total_amount' => $flower->price,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'flower_id' => $flower->id,
            'quantity' => 1,
            'price' => $flower->price,
        ]);
    }
}

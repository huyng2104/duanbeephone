<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Order;

class PaymentTestSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::orderBy('id', 'desc')->take(10)->get();
        if ($orders->isEmpty()) {
            return;
        }

        $methods = Payment::METHODS;
        $statuses = Payment::STATUSES;

        $count = 0;
        foreach ($orders as $order) {
            if ($count >= 5) {
                break;
            }
            Payment::create([
                'order_id' => $order->id,
                'method' => $methods[array_rand($methods)],
                'amount' => $order->total_price,
                'status' => $statuses[array_rand($statuses)],
                'transaction_id' => 'TXN' . strtoupper(uniqid()),
            ]);
            $count++;
        }
    }
}

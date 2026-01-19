<?php

namespace Database\Seeders;

use App\Models\Order;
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
        // Check if orders already exist
        if (Order::count() > 0) {
            return; // Already seeded
        }

        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        for ($i = 1; $i <= 50; $i++) {
            Order::create([
                'user_id' => $users->random()->id,
                'order_number' => 'ORD-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'status' => $statuses[array_rand($statuses)],
                'total_amount' => rand(100, 5000) + rand(0, 99) / 100,
                'currency' => 'USD',
                'payment_method' => collect(['credit_card', 'paypal', 'bank_transfer'])->random(),
                'notes' => collect([
                    'Rush delivery requested',
                    'Gift wrapping required',
                    'Special instructions: Handle with care',
                    'Standard delivery',
                    null,
                ])->random(),
            ]);
        }
    }
}

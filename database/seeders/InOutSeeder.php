<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InOut;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;

class InOutSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->info('No users or products found, skipping InOut seeding.');
            return;
        }

        foreach ($products as $product) {
            // Randomly create 3-5 transactions per product
            for ($i = 0; $i < rand(3, 5); $i++) {
                $type = rand(0, 1) ? 'in' : 'out';
                $quantity = rand(1, 20);

                InOut::create([
                    'user_id' => $users->random()->id,
                    'product_id' => $product->id,
                    'type' => $type,
                    'quantity' => $quantity,
                    'is_return' => false,
                    'note' => $type === 'in' ? 'Stock added' : 'Stock removed',
                    'transaction_date' => Carbon::now()->subDays(rand(0, 30)),
                ]);

                // Optional: Update product stock accordingly
                if ($type === 'in') {
                    $product->quantity += $quantity;
                } else {
                    $product->quantity -= $quantity;
                    if ($product->quantity < 0) $product->quantity = 0;
                }
            }

            $product->save();
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all cashiers and eager load their branch
        $cashiers = User::where('role', 'cashier')->with('branch')->get();
        $products = Product::all();

        if ($cashiers->isEmpty() || $products->isEmpty()) {
            $this->command->info('Skipping TransactionSeeder: No cashiers or products found.');
            return;
        }

        // Start from the beginning of the current month
        $currentDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        // Create 50 transactions
        for ($i = 0; $i < 100; $i++) {
            $cashier = $cashiers->random();
            $branch = $cashier->branch;

            // Add random hours and minutes to make timestamps unique and sequential
            $currentDate->addHours(rand(1, 5))->addMinutes(rand(1, 59));
            
            if ($currentDate->gt($endDate)) {
                // If we go past the end of the month, break the loop
                break;
            }

            $totalAmount = 0;
            $transactionItemsData = [];
            $itemCount = rand(1, 5);
            $selectedProducts = $products->random($itemCount);

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $itemPrice = $product->price;
                $totalAmount += ($itemPrice * $quantity);
                $transactionItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $itemPrice,
                ];
            }

            $transaction = Transaction::create([
                'user_id' => $cashier->id,
                'branch_id' => $branch->id,
                'total_amount' => $totalAmount,
                'payment_method' => ['cash', 'qris'][rand(0, 1)],
                'created_at' => $currentDate,
                'updated_at' => $currentDate,
            ]);

            $transaction->items()->createMany($transactionItemsData);
        }
    }
}
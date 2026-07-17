<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Str;

class BranchAndCashierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            ['name' => 'Bandar', 'address' => 'Jl. Raya Bandar No. 1'],
            ['name' => 'Blado', 'address' => 'Jl. Raya Blado No. 2'],
            ['name' => 'Wonotunggal', 'address' => 'Jl. Raya Wonotunggal No. 3'],
        ];

        foreach ($branches as $branchData) {
            $branch = Branch::firstOrCreate(
                ['name' => $branchData['name']],
                ['address' => $branchData['address']]
            );

            $cashierName = str_replace('TeaTime ', '', $branch->name) . ' Cashier';
            $cashierEmail = Str::slug($cashierName, '_') . '@teatime.com';

            User::firstOrCreate(
                ['email' => $cashierEmail],
                [
                    'name' => $cashierName,
                    'password' => bcrypt('password'),
                    'role' => 'cashier',
                    'branch_id' => $branch->id,
                ]
            );
        }
    }
}

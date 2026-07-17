<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Http\Resources\TransactionResource;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with([
            'user' => fn($query) => $query->withTrashed(), // User uses SoftDeletes
            'branch', // Branch DOES NOT use SoftDeletes
            'items.product' => fn($query) => $query->withTrashed(), // Product uses SoftDeletes
        ]);

        // Filter by year
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        // Filter by month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        return TransactionResource::collection(
            $query->latest()->paginate(15) // Paginate the filtered results
        );
    }

    public function getTransactionYears(Request $request)
    {
        $query = Transaction::query();

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $years = $query->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
            
        return response()->json($years);
    }
}

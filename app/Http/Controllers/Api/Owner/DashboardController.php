<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function summary(Request $request)
    {
        $branchId = $request->query('branch_id');

        // If no branch is specified, return only high-level global totals.
        if (!$branchId) {
            return response()->json([
                'total_revenue' => Transaction::sum('total_amount'),
                'total_orders' => Transaction::count(),
                'total_products_sold' => TransactionItem::sum('quantity'),
            ]);
        }

        // --- Detailed, Filterable Stats ---
        $baseQuery = Transaction::query();
        if ($branchId && $branchId !== 'all') {
            $baseQuery->where('branch_id', $branchId);
        }

        // KPI Calculations for the detailed view
        $dailySales = (clone $baseQuery)->whereDate('created_at', Carbon::today())->sum('total_amount');
        $weeklySales = (clone $baseQuery)->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_amount');
        $monthlySales = (clone $baseQuery)->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('total_amount');
        
        $transactionIds = (clone $baseQuery)->pluck('id');
        $totalProductsSoldFiltered = TransactionItem::whereIn('transaction_id', $transactionIds)->sum('quantity');
        
        $cashRevenue = (clone $baseQuery)->where('payment_method', 'cash')->sum('total_amount');
        $qrisRevenue = (clone $baseQuery)->where('payment_method', 'qris')->sum('total_amount');
        $totalOrdersFiltered = (clone $baseQuery)->count();

        // Chart Data Calculation (Last 7 Days, filtered)
        $salesChartQuery = Transaction::query();
        if ($branchId && $branchId !== 'all') {
            $salesChartQuery->where('branch_id', $branchId);
        }
        
        $salesChartData = $salesChartQuery->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->keyBy('date');

        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dates->push(Carbon::now()->subDays($i)->format('Y-m-d'));
        }

        $chartData = $dates->map(function ($date) use ($salesChartData) {
            return [
                'x' => $date,
                'y' => $salesChartData->get($date)->total ?? 0,
            ];
        });

        return response()->json([
            'daily_sales' => $dailySales,
            'weekly_sales' => $weeklySales,
            'monthly_sales' => $monthlySales,
            'cash_revenue' => $cashRevenue,
            'qris_revenue' => $qrisRevenue,
            'total_orders' => $totalOrdersFiltered,
            'total_products_sold' => $totalProductsSoldFiltered,
            'chart_data' => $chartData,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FinancialReportController extends Controller
{

    public function index(Request $request)
    {
        $from = $request->from_date;
        $to = $request->to_date;

        $salesQuery = Sale::query();
        $expenseQuery = Expense::query();

        if ($from && $to) {
            $fromDate = Carbon::parse($from)->startOfDay(); // 00:00:00
            $toDate = Carbon::parse($to)->endOfDay();       // 23:59:59

            $salesQuery->whereBetween('created_at', [$fromDate, $toDate]);
            $expenseQuery->whereBetween('expense_date', [$fromDate, $toDate]);
        }

        $totalSales = $salesQuery->sum('total_amount');
        $totalExpense = $expenseQuery->sum('amount');

        $profit = $totalSales - $totalExpense;

        return view('reports.financial', compact(
            'totalSales',
            'totalExpense',
            'profit',
            'from',
            'to'
        ));
    }
}

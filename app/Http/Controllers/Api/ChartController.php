<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ChartController extends Controller
{
    public function journalPerMonth(Request $request)
    {
        $year = $request->year ?? now()->year;

        $data = Journal::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $totals = [];

        for ($i = 1; $i <= 12; $i++) {
            $monthData = $data->firstWhere('month', $i);
            $months[] = Carbon::create()->month($i)->format('M');
            $totals[] = $monthData ? $monthData->total : 0;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'months' => $months,
                'totals' => $totals,
            ]
        ]);
    }
}
<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;

class ReportService
{
    /**
     * Generate total expenses by category for a given user.
     */
    public static function generateTotalByCategory(User $user): array | Collection
    {
        $totals = $user->expenses()
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category:id,name,color')
            ->get();

        return $totals->map(fn($item) => [
            'category' => [
                'id' => $item->category->id,
                'name' => $item->category->name,
                'color' => $item->category->color,
            ],
            'total' => Number::currency($item->total ?? 0),
        ]);
    }

    /**
     * Generate expense summary for a given user within a date range.
     */
    public static function summaryByDateRange(User $user, string $startDate, string $endDate): array
    {
        $expenses = $user->expenses()
            ->whereBetween('date', [$startDate, $endDate])
            ->with('category:id,name,color')
            ->get();

        return [
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'total_expenses' => Number::currency($expenses->sum('amount') ?? 0),
            'average' => Number::currency($expenses->avg('amount') ?? 0),
            'by_category' => $expenses->groupBy('category_id')->map(function ($items) {
                $item = $items->first();

                return [
                    'id' => $item->category->id,
                    'name' => $item->category->name,
                    'total' => Number::currency($items->sum('amount') ?? 0),
                    'count' => $items->count(),
                ];
            })->values(),
        ];
    }
    /**
     * Generate monthly report for a given user and year.
     */
    public static function monthlyReport(User $user, int $year): array
    {
        // Fetch total expenses grouped by month
        $expenses = $user
            ->expenses()
            ->whereYear('date', $year)
            ->selectRaw('MONTH(date) as month, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Map through all months to ensure each month is represented
        $months = collect(range(1, 12))->map(function ($month) use ($expenses) {
            $data = $expenses->firstWhere('month', $month);

            return [
                'month' => $month,
                'month_name' => Carbon::create()->month($month)->format('F'),
                'total' => $data ? $data->total : 0,
                'count' => $data ? $data->count : 0,
            ];
        });

        return [
            'year' => $year,
            'months' => $months->map(function ($item) {
                $item['total'] = Number::currency($item['total']);
                return $item;
            }),
            'yearly_total' => Number::currency($months->sum('total')),
        ];
    }
}

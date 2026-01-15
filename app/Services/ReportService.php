<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Number;

class ReportService
{
    /**
     * Generate total expenses by category for a given user.
     */
    public static function generateTotalByCategory(User $user): array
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
                return [
                    'id' => $items->first()->category->id,
                    'name' => $items->first()->category->name,
                    'total' => Number::currency($items->sum('amount') ?? 0),
                    'count' => $items->count(),
                ];
            })->values(),
        ];
    }
}

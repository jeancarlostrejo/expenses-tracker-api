<?php

namespace App\Services;

use App\Models\User;

class ReportService
{
    /**
     * Generate total expenses by category for a given user.
     */
    public static function generateTotalByCategory(User $user)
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
            'total' => $item->total,
        ]);
    }
}

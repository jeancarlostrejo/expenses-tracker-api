<?php

namespace App\Http\Controllers;

use App\Http\Requests\DateRangeRequest;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ExpenseController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResource
    {
        $expenses = Auth::user()->expenses()->with('category')->get();

        return ExpenseResource::collection($expenses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExpenseRequest $request): JsonResponse
    {
        $expense = Auth::user()->expenses()->create($request->validated());
        $expense->load('category');

        return new ExpenseResource($expense)->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense): JsonResource
    {
        Gate::authorize('view', $expense);

        return new ExpenseResource($expense->load(['category', 'user']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request, Expense $expense): JsonResource
    {
        Gate::authorize('update', $expense);

        $expense->update($request->validated());
        $expense->load('category');

        return new ExpenseResource($expense);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense): JsonResponse
    {
        Gate::authorize('delete', $expense);

        $expense->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Total expenses by category
     */
    public function totalByCategory(Request $request): JsonResponse
    {
        $data = $this->reportService::generateTotalByCategory(Auth::user());

        return response()->json(['data' => $data]);
    }

    /**
     * Expense summary by date range
     */
    public function summary(DateRangeRequest $request): JsonResponse
    {
        ['start_date' => $startDate, 'end_date' => $endDate] = $request->validated();

        $data = $this->reportService::summaryByDateRange(
            Auth::user(),
            $startDate,
            $endDate
        );

        return response()->json(['data' => $data]);
    }

    public function monthlyReport(Request $request, int $year): JsonResponse
    {
        $data = $this->reportService::monthlyReport(
            Auth::user(),
            $year
        );

        return response()->json(['data' => $data]);
    }
}

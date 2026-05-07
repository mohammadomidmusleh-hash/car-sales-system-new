<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * List all sales.
     */
    public function index(Request $request): View
    {
        $sales = Sale::with(['car', 'customer'])
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    /**
     * Show create form.
     * Only cars with status 'available' can be sold.
     */
    public function create(): View
    {
        // A car can only be sold once
        $soldCarIds = Sale::pluck('car_id');
        $cars       = Car::where('status', 'available')
                         ->whereNotIn('id', $soldCarIds)
                         ->get();
        $customers  = Customer::orderBy('name')->get();

        return view('sales.create', compact('cars', 'customers'));
    }

    /**
     * Store new sale and mark car as sold.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id'      => 'required|exists:cars,id|unique:sales,car_id',
            'customer_id' => 'required|exists:customers,id',
            'price'       => 'required|numeric|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:1000',
        ]);

        Sale::create($validated);

        // Mark car as sold
        Car::find($validated['car_id'])->update(['status' => 'sold']);

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded successfully.');
    }

    /**
     * Show sale detail.
     */
    public function show(Sale $sale): View
    {
        $sale->load(['car.purchase', 'car.expenses', 'customer']);

        return view('sales.show', compact('sale'));
    }

    /**
     * Show edit form.
     */
    public function edit(Sale $sale): View
    {
        $cars      = Car::all();
        $customers = Customer::orderBy('name')->get();

        return view('sales.edit', compact('sale', 'cars', 'customers'));
    }

    /**
     * Update sale.
     */
    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'car_id'      => 'required|exists:cars,id|unique:sales,car_id,' . $sale->id,
            'customer_id' => 'required|exists:customers,id',
            'price'       => 'required|numeric|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:1000',
        ]);

        $sale->update($validated);

        return redirect()->route('sales.index')
            ->with('success', 'Sale updated successfully.');
    }

    /**
     * Delete sale and revert car status to available.
     */
    public function destroy(Sale $sale): RedirectResponse
    {
        $carId = $sale->car_id;
        $sale->delete();

        Car::find($carId)?->update(['status' => 'available']);

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted. Car status reverted to available.');
    }

    /*
    |--------------------------------------------------------------------------
    | Profit Report
    |--------------------------------------------------------------------------
    */

    /**
     * Show profit report.
     * Profit per car = sale price - purchase price - all related expenses
     */
    public function profitReport(Request $request): View
    {
        $query = Sale::with(['car.purchase', 'car.expenses', 'customer'])
            ->orderByDesc('date');

        // Filter by date range
        if ($request->filled('from')) {
            $query->where('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('date', '<=', $request->to);
        }

        $sales = $query->get();

        // Build per-sale profit rows
        $rows = $sales->map(function (Sale $sale) {
            $purchasePrice  = $sale->car->purchase?->price ?? 0;
            $totalExpenses  = $sale->car->expenses->sum('amount');
            $profit         = $sale->price - $purchasePrice - $totalExpenses;

            return [
                'sale'           => $sale,
                'purchase_price' => $purchasePrice,
                'expenses'       => $totalExpenses,
                'profit'         => $profit,
            ];
        });

        $totals = [
            'revenue'   => $rows->sum(fn($r) => $r['sale']->price),
            'costs'     => $rows->sum(fn($r) => $r['purchase_price']),
            'expenses'  => $rows->sum(fn($r) => $r['expenses']),
            'profit'    => $rows->sum(fn($r) => $r['profit']),
        ];

        return view('reports.profits', compact('rows', 'totals', 'sales'));
    }
}

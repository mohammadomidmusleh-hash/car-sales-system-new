<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CarController extends Controller
{
    /**
     * Display a list of all cars.
     */
    public function index(Request $request): View
    {
        $query = Car::with(['purchase', 'sale', 'expenses']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by brand or model
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $cars = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new car.
     */
    public function create(): View
    {
        return view('cars.create');
    }

    /**
     * Store a newly created car in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand'      => 'required|string|max:100',
            'model'      => 'required|string|max:100',
            'year'       => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price_buy'  => 'required|numeric|min:0',
            'price_sell' => 'required|numeric|min:0',
            'status'     => 'required|in:available,sold,pending',
        ]);

        Car::create($validated);

        return redirect()->route('cars.index')
            ->with('success', 'Car added successfully.');
    }

    /**
     * Display a single car with full details.
     */
    public function show(Car $car): View
    {
        $car->load(['purchase', 'sale.customer', 'expenses']);

        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing an existing car.
     */
    public function edit(Car $car): View
    {
        return view('cars.edit', compact('car'));
    }

    /**
     * Update an existing car record.
     */
    public function update(Request $request, Car $car): RedirectResponse
    {
        $validated = $request->validate([
            'brand'      => 'required|string|max:100',
            'model'      => 'required|string|max:100',
            'year'       => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price_buy'  => 'required|numeric|min:0',
            'price_sell' => 'required|numeric|min:0',
            'status'     => 'required|in:available,sold,pending',
        ]);

        $car->update($validated);

        return redirect()->route('cars.index')
            ->with('success', 'Car updated successfully.');
    }

    /**
     * Delete a car record.
     */
    public function destroy(Car $car): RedirectResponse
    {
        // Cascade is set in migration; this will delete related purchase/sale/expenses too
        $car->delete();

        return redirect()->route('cars.index')
            ->with('success', 'Car deleted successfully.');
    }
}

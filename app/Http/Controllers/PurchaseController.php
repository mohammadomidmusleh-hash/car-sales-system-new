<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    /**
     * List all purchases.
     */
    public function index(Request $request): View
    {
        $purchases = Purchase::with('car')
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        return view('purchases.index', compact('purchases'));
    }

    /**
     * Show create form.
     * Only cars without an existing purchase record are shown.
     */
    public function create(): View
    {
        // A car can only be purchased once
        $purchasedCarIds = Purchase::pluck('car_id');
        $cars = Car::whereNotIn('id', $purchasedCarIds)->get();

        return view('purchases.create', compact('cars'));
    }

    /**
     * Store new purchase and update car status to pending/available.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id'      => 'required|exists:cars,id|unique:purchases,car_id',
            'seller_name' => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:1000',
        ]);

        Purchase::create($validated);

        // Update the car's buy price to match actual purchase price
        $car = Car::find($validated['car_id']);
        $car->update(['price_buy' => $validated['price']]);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase recorded successfully.');
    }

    /**
     * Show purchase detail.
     */
    public function show(Purchase $purchase): View
    {
        $purchase->load('car.expenses');

        return view('purchases.show', compact('purchase'));
    }

    /**
     * Show edit form.
     */
    public function edit(Purchase $purchase): View
    {
        $cars = Car::all();

        return view('purchases.edit', compact('purchase', 'cars'));
    }

    /**
     * Update purchase.
     */
    public function update(Request $request, Purchase $purchase): RedirectResponse
    {
        $validated = $request->validate([
            'car_id'      => 'required|exists:cars,id|unique:purchases,car_id,' . $purchase->id,
            'seller_name' => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:1000',
        ]);

        $purchase->update($validated);

        // Keep car price_buy in sync
        $purchase->car->update(['price_buy' => $validated['price']]);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase updated successfully.');
    }

    /**
     * Delete purchase.
     */
    public function destroy(Purchase $purchase): RedirectResponse
    {
        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully.');
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $totalCars     = \App\Models\Car::count();
    $availableCars = \App\Models\Car::where('status', 'available')->count();
    $soldCars      = \App\Models\Car::where('status', 'sold')->count();

    // Total profit = sum(sale prices) - sum(purchase prices) - sum(expenses)
    $totalSaleRevenue    = \App\Models\Sale::sum('price');
    $totalPurchaseCost   = \App\Models\Purchase::sum('price');
    $totalExpenses       = \App\Models\Expense::sum('amount');
    $totalProfit         = $totalSaleRevenue - $totalPurchaseCost - $totalExpenses;

    // Monthly sales for chart (last 6 months)
    $monthlySales = \App\Models\Sale::selectRaw("DATE_FORMAT(date, '%Y-%m') as month, SUM(price) as total")
        ->where('date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $monthlyPurchases = \App\Models\Purchase::selectRaw("DATE_FORMAT(date, '%Y-%m') as month, SUM(price) as total")
        ->where('date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $recentSales = \App\Models\Sale::with(['car', 'customer'])
        ->orderByDesc('date')
        ->limit(5)
        ->get();

    return view('dashboard', compact(
        'totalCars', 'availableCars', 'soldCars',
        'totalProfit', 'totalSaleRevenue', 'totalPurchaseCost', 'totalExpenses',
        'monthlySales', 'monthlyPurchases', 'recentSales'
    ));
})->name('dashboard');

// Resource Routes
Route::resource('cars', CarController::class);
Route::resource('customers', CustomerController::class);
Route::resource('purchases', PurchaseController::class);
Route::resource('sales', SaleController::class);

// Reports
Route::get('/reports/profits', [SaleController::class, 'profitReport'])->name('reports.profits');

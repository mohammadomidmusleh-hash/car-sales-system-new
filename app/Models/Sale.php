<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'customer_id',
        'price',
        'date',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'date'  => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    |
    | Sale belongsTo Car      — one sale is for one specific car.
    | Sale belongsTo Customer — the buyer in this transaction.
    |
    */

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Profit for this specific sale.
     * sale price - purchase price - all car expenses
     */
    public function getProfitAttribute(): ?float
    {
        $car = $this->car;

        if (! $car || ! $car->purchase) {
            return null;
        }

        $totalExpenses = $car->expenses->sum('amount');

        return $this->price - $car->purchase->price - $totalExpenses;
    }
}

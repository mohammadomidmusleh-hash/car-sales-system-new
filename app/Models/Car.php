<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'price_buy',
        'price_sell',
        'status',
    ];

    protected $casts = [
        'price_buy'  => 'decimal:2',
        'price_sell' => 'decimal:2',
        'year'       => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    |
    | Car hasOne Purchase  — each car was bought once from a seller.
    | Car hasOne Sale      — each car can be sold once to a customer.
    | Car hasMany Expenses — a car may have multiple maintenance/repair costs.
    |
    */

    public function purchase(): HasOne
    {
        return $this->hasOne(Purchase::class);
    }

    public function sale(): HasOne
    {
        return $this->hasOne(Sale::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Computed / Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Full label: Brand + Model + Year
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model} ({$this->year})";
    }

    /**
     * Profit = sale price - purchase price - total expenses
     * Returns null if the car has not been purchased or sold yet.
     */
    public function getProfitAttribute(): ?float
    {
        if (! $this->sale || ! $this->purchase) {
            return null;
        }

        $totalExpenses = $this->expenses->sum('amount');

        return $this->sale->price - $this->purchase->price - $totalExpenses;
    }

    /**
     * Status badge colour helper (for Blade).
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'available' => 'success',
            'sold'      => 'danger',
            'pending'   => 'warning',
            default     => 'secondary',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'seller_name',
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
    | Purchase belongsTo Car — each purchase record belongs to one car.
    |
    */

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}

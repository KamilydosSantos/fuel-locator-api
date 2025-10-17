<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelPriceSuggestion extends Model
{
    use HasFactory;

    protected $table = 'fuel_price_suggestions';

    protected $fillable = [
        'user_id',
        'fuel_price_id',
        'status_id',
        'suggested_price',
        'photo_path',
        'suggested_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fuelPrice()
    {
        return $this->belongsTo(FuelPrice::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}

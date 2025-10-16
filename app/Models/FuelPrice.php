<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelPrice extends Model
{
    use HasFactory;

    protected $table = 'fuel_prices';

    protected $fillable = [
        'station_id',
        'fuel_id',
        'price',
        'is_valid',
        'last_updated_at',
    ];

    public function fuel()
    {
        return $this->belongsTo(Fuel::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function suggestions()
    {
        return $this->hasMany(FuelPriceSuggestion::class);
    }
}

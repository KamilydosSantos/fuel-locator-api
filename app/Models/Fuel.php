<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fuel extends Model
{
    use HasFactory;

    protected $table = 'fuels';

    protected $fillable = [
        'name',
    ];

    public function fuelPrices()
    {
        return $this->hasMany(FuelPrice::class);
    }
}

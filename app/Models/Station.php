<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $table = 'stations';

    protected $fillable = [
        'osm_id',
        'address_id',
        'name',
        'brand',
    ];

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function fuelPrices()
    {
        return $this->hasMany(FuelPrice::class);
    }
}

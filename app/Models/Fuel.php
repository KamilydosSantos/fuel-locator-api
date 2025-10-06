<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fuel extends Model
{
    protected $table = 'fuels';

    protected $fillable = [
        'name',
    ];

    public function prices()
    {
        return $this->hasMany(FuelPrice::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $table = 'stations';

    protected $fillable = [
        'address_id',
        'name',
        'brand',
    ];

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function prices()
    {
        return $this->hasMany(FuelPrice::class);
    }
}

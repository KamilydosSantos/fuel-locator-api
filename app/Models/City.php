<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'cities';

    protected $fillable = [
        'name',
        'state',
        'latitude',
        'longitude',
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
}

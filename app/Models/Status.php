<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $table = 'status';

    protected $fillable = ['name'];

    public function requests()
    {
        return $this->hasMany(RoleChangeRequest::class, 'status_id');
    }

    public function suggestions()
    {
        return $this->hasMany(FuelPriceSuggestion::class);
    }
}

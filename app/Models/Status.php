<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'status';

    protected $fillable = ['name'];

    public function requests()
    {
        return $this->hasMany(RoleChangeRequest::class, 'status_id');
    }
}

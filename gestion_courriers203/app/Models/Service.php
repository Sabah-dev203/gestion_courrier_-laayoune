<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'description'];

    public function employers()
    {
        return $this->hasMany(Employer::class);
    }

    public function courriers()
    {
        return $this->hasMany(Courrier::class);
    }
}




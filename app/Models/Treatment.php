<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Treatment extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    public function checkups()
    {
        return $this->hasMany(Checkup::class);
    }
}

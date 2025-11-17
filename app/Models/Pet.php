<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Pet extends Model
{
    protected $fillable = [
        'name',
        'type',
        'age',
        'weight',
        'owner_id',
        'code',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function checkups()
    {
        return $this->hasMany(Checkup::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Church extends Model
{
    /** @use HasFactory<\Database\Factories\ChurchFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function smallGroups()
    {
        return $this->hasMany(SmallGroup::class);
    }
}

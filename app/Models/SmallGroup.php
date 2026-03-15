<?php

namespace App\Models;

use App\Traits\BelongsToChurch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmallGroup extends Model
{
    /** @use HasFactory<\Database\Factories\SmallGroupFactory> */
    use HasFactory, BelongsToChurch;

    protected $fillable = [
        'name',
        'church_id',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function church()
    {
        return $this->belongsTo(Church::class);
    }
}

<?php

namespace App\Models;

use App\Traits\BelongsToChurch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrayerRequest extends Model
{
    use HasFactory, SoftDeletes, BelongsToChurch;
    protected $guarded = [];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function smallGroup()
    {
        return $this->belongsTo(SmallGroup::class, 'small_group_id');
    }

    public function scopeVisibleTo(Builder $query, User $user)
    {
        // 1. The Admin Bypass
        if (in_array($user->role, ['admin', 'superadmin'])) {
            return $query;
        }

        // 2. The Logic Block
        return $query->where(function ($q) use ($user) {

            // Rule A: Public to the youth group
            $q->where('visibility', 'youth_group');

            if ($user->small_group_id) {
                // Rule B: Public to the user's specific small group
                $q->orWhere(function ($q2) use ($user) {
                    $q2->where('visibility', 'small_group')
                        ->where('small_group_id', $user->small_group_id);
                });

                // Rule C: Leaders only
                if ($user->role === 'leader') {
                    $q->orWhere(function ($q3) use ($user) {
                        $q3->where('visibility', 'leaders')
                            ->where('small_group_id', $user->small_group_id);
                    });
                }
            }

            // Rule D: The Author
            $q->orWhere('user_id', $user->id);
        });
    }
}

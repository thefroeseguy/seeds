<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToChurch
{
    protected static function bootBelongsToChurch()
    {
        if (auth()->check() && auth()->user()->church_id) {
            static::addGlobalScope('church', function (Builder $builder) {
                $builder->where('church_id', auth()->user()->church_id);
            });
        }

        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->church_id && !$model->church_id) {
                $model->church_id = auth()->user()->church_id;
            }
        });
    }
}

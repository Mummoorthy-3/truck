<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait MultitenantTrait
{
    /**
     * Boot the multitenant trait.
     */
    protected static function bootMultitenantTrait(): void
    {
        // Add global scope to all queries
        static::addGlobalScope('company', function (Builder $builder) {
            if (Auth::check()) {
                $builder->where('company_id', Auth::user()->company_id ?? 0);
            }
        });

        // Automatically set company_id on creation
        static::creating(function ($model) {
            if (Auth::check() && !isset($model->company_id)) {
                $model->company_id = Auth::user()->company_id;
            }

            if (Auth::check() && !isset($model->created_by)) {
                $model->created_by = Auth::id();
            }
        });
    }
}

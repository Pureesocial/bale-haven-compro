<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['visitor', 'kind', 'name', 'label', 'path', 'locale', 'source', 'medium', 'campaign', 'device', 'browser', 'os', 'country'])]
class SiteVisit extends Model
{
    public const UPDATED_AT = null;

    public function scopeViews(Builder $q): Builder
    {
        return $q->where('kind', 'view');
    }

    public function scopeEvents(Builder $q, ?string $name = null): Builder
    {
        return $q->where('kind', 'event')->when($name, fn ($q) => $q->where('name', $name));
    }
}

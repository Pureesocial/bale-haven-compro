<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'size', 'price_from', 'price_to', 'total_units', 'booked_units', 'contracted_units', 'is_published', 'sort', 'images', 'description', 'category', 'floors', 'roi'])]
class UnitType extends Model
{
    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'size' => 'float', 'images' => 'array', 'floors' => 'array', 'roi' => 'array'];
    }

    public function getLabelAttribute(): string
    {
        return $this->name.' · '.rtrim(rtrim(number_format($this->size, 1, ',', ''), '0'), ',').' m²';
    }

    public function getPriceLabelAttribute(): string
    {
        $fmt = fn (int $v) => $v >= 1_000_000_000
            ? 'Rp'.rtrim(rtrim(number_format($v / 1e9, 3, ',', '.'), '0'), ',').' miliar'
            : 'Rp'.number_format($v / 1e6, 0, ',', '.').' juta';

        return $fmt($this->price_from).($this->price_to ? ' – '.$fmt($this->price_to) : '');
    }
}

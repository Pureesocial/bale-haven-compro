<?php

namespace App\Models;

use App\Support\Content;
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

    // Teks tampilan (diterjemahkan); label mentah tetap dipakai sebagai nilai form dan data lead.
    public function getDisplayLabelAttribute(): string
    {
        $tail = substr($this->label, strlen($this->name));

        return __($this->name).(in_array(app()->getLocale(), ['id', 'fr', 'ru'], true) ? $tail : str_replace(',', '.', $tail));
    }

    public function getPriceLabelAttribute(): string
    {
        $fmt = fn (int $v) => Content::price($v);

        return $fmt($this->price_from).($this->price_to ? ' – '.$fmt($this->price_to) : '');
    }
}

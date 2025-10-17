<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Slot;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'scale',
        'type',
        'inclusive_costs',
        'maximum_load',
        'starting_price',
        'in_stock',
        'is_active'
    ];

    protected $casts = [
        'name' => 'string',
        'scale' => 'string',
        'type' => 'string',
        'inclusive_costs' => 'string',
        'maximum_load' => 'string',
        'starting_price' => 'string',
        'in_stock' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
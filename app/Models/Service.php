<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'unit',
        'base_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(ServiceOption::class);
    }

    public function activeOptions(): HasMany
    {
        return $this->hasMany(ServiceOption::class)->where('is_active', true);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ServiceMaterial::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}


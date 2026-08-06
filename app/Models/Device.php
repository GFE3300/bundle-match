<?php

namespace App\Models;

use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'storage_gb',
        'condition',
        'retail_price_cents',
    ];

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }
}

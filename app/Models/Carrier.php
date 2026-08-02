<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    /** @use HasFactory<\Database\Factories\CarrierFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'country_code',
    ];

    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class);
    }
}

<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    protected $table = 'customer';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'phone',
        'country_id',
        'status'
    ];

    protected $casts = [
        'status' => CustomerStatus::class
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function stripedPhone(): Attribute
    {
        return Attribute::make(get: function () {
            $phone = $this->attributes['phone'] ?? null;

            if (!$phone) return null;

            return preg_replace('/^\(\d+\)\s*/', '', $phone);
        });
    }
}

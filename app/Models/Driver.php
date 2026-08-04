<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Driver extends Model
{
    protected $fillable = [
        'name',
        'national_id',
        'phone_number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

     public function gateTransactions(): HasMany
    {
        return $this->hasMany(GateTransaction::class);
    }
}

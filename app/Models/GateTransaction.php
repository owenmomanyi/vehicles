<?php

namespace App\Models;

use App\Enums\GateTransactionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GateTransaction extends Model
{   
    use SoftDeletes;
    
    protected $fillable = [
        'reference_no',
        'vehicle_id',
        'driver_id',
        'time_in',
        'gated_in_by',
        'time_out',
        'gated_out_by',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'status' => GateTransactionStatus::class,
            'time_in' => 'datetime',
            'time_out' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function gatedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gated_in_by');
    }

    public function gatedOutBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gated_out_by');
    }
    

}

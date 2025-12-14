<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'laundry_service_id',
        'quantity',
        'total_price',
        'status',
        'pickup_date',
        'delivery_date',
        'delivery_address',
        'special_instructions',
        'is_paid',
        'payment_method',
    ];

    protected $casts = [
        'pickup_date' => 'datetime',
        'delivery_date' => 'datetime',
        'is_paid' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function laundryService()
    {
        return $this->belongsTo(LaundryService::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isInProcess()
    {
        return $this->status === 'in_process';
    }

    public function isReadyForDelivery()
    {
        return $this->status === 'ready_for_delivery';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function canBeCancelled()
    {
        return $this->status === 'pending';
    }

    public function canBeUpdated()
    {
        return $this->status === 'pending';
    }
}

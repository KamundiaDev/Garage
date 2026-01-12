<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceJob extends Model
{
    use HasFactory;

    // Mass-assignable fields
    protected $fillable = [
        'customer_id',
        'service_id',
        'labor_cost',
        'status',
        'notes',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function spares()
    {
        return $this->hasMany(ServiceSpare::class);
    }

    // // Calculated totals
    // public function totalSparesCost()
    // {
    //     return $this->spares->sum(fn ($s) => $s->price * $s->quantity);
    // }

    // public function totalCost()
    // {
    //     return $this->labor_cost + $this->totalSparesCost();
    // }

    public function getTotalCostAttribute()
    {
        return $this->labor_cost
            + $this->spares->sum(fn ($spare) => $spare->price * $spare->quantity);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function totalCost()
    {
        $sparesTotal = $this->spares->sum(function ($spare) {
            return $spare->price * $spare->quantity;
        });

        return $this->labor_cost + $sparesTotal;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

    protected $fillable = ['name', 'price', 'description'];

    public function invoices()
    {
    return $this->hasMany(Invoice::class);
    }

    public function spares()
    {
        return $this->hasMany(ServiceSpare::class);
    }

    public function totalSparesCost()
    {
        return $this->spares->sum(fn ($s) => $s->price * $s->quantity);
    }

    public function totalCost()
    {
        return $this->labor_cost + $this->totalSparesCost();
    }

}

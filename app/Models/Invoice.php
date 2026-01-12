<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_id',
        'service_job_id',
        'total',
        'type',
    ];

    public function items() {
    return $this->hasMany(InvoiceItem::class, 'invoice_id', 'id');
}


    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceJob()
    {
        return $this->hasOne(ServiceJob::class, 'id', 'service_job_id'); // if you have a service_job_id
    }
}

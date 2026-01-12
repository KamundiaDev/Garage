<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSpare extends Model
{
    // Mass-assignable fields
    protected $fillable = [
        'service_job_id',
        'product_id',
        'quantity',
        'price',
    ];

    public function serviceJob()
    {
        return $this->belongsTo(ServiceJob::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Fields that can be mass assigned
    protected $fillable = [
        
        'name',
        'phone',
        'vehicle_number',
        'vehicle_model',
    ];

    // Relationships
    public function serviceJobs()
    {
        return $this->hasMany(ServiceJob::class);
    }
}

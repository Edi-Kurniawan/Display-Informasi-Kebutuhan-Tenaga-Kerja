<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobRequest extends Model
{
    protected $fillable = [
        'company_id',
        'position',
        'quantity',
        'location',
        'deadline',
        'status',
        'queue_number',
        'is_called',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

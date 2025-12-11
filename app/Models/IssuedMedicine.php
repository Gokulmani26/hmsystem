<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssuedMedicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'patient_id',
        'quantity',
        'issued_by',
        'cost',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}

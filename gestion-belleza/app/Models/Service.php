<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // <--- ESTA LINEA FALTABA

class Service extends Model
{
    protected $fillable = ['name', 'description', 'price', 'duration_minutes', 'category', 'is_active'];

    public function appointments() {
        return $this->belongsToMany(Appointment::class)
                    ->withPivot('price_at_appointment')
                    ->withTimestamps();
    }
}
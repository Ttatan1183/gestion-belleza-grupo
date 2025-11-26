<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // <--- IMPORTANTE

class Client extends Model
{
    protected $fillable = ['first_name', 'last_name', 'cedula', 'email', 'phone', 'alias'];

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}
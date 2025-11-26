<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // <--- IMPORTANTE

class Appointment extends Model
{
    protected $fillable = ['client_id', 'user_id', 'scheduled_at', 'end_time', 'status', 'total_price', 'notes'];
    
    protected $casts = [
        'scheduled_at' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function services() {
        return $this->belongsToMany(Service::class)
                    ->withPivot('price_at_appointment')
                    ->withTimestamps();
    }

    public function payment() {
        return $this->hasOne(Payment::class);
    }
}
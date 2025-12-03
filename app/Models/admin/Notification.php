<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
     protected $table = 'notifications';
    protected $primaryKey = 'id';
     public $timestamps = true;
    protected $fillable = ['title', 'message', 'booking_id', 'is_read'];
    public function booking()
    {
        return $this->belongsTo(\App\Models\clients\Booking::class, 'booking_id', 'bookingid');
    }
}

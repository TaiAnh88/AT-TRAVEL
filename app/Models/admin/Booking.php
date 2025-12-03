<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'tbl_booking';
    protected $primaryKey = 'bookingid';
    public $timestamps = false;

    protected $fillable = [
        'tourid',
        'userid',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'bookingDate',
        'numAdults',
        'numChildren',
        'totalPrice',
        'bookingStatus',
        'specialRequests',
        'payment_method'
    ];


    // Liên kết với Tour
    public function tour()
    {
        return $this->belongsTo(Tour::class, 'tourid', 'tourid');
    }
}

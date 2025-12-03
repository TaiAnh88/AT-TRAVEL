<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;
use App\Models\clients\Tours;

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

    protected $casts = [
        'totalPrice' => 'decimal:0',
        'bookingDate' => 'datetime',
        'numAdults' => 'integer',
        'numChildren' => 'integer',
        
    ];

     public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }

    /**
     * Relationship với Tour
     */
    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tourid', 'tourid');
    }

     public function scopePending($query)
    {
        return $query->where('bookingStatus', 'pending');
    }

    public function getFormattedTotalPriceAttribute()
    {
        return number_format($this->totalPrice, 0, ',', '.') . ' VNĐ';
    }
    

    //public function getUserBookings($userId)
    //{
        //return $this->join('tbl_tour', 'tbl_booking.tourid', '=', 'tbl_tour.tourid')
                    //->where('tbl_booking.userid', $userId)
                    //->orderBy('tbl_booking.bookingDate', 'desc')
                    //->select('tbl_booking.*', 'tbl_tour.title', 'tbl_tour.startDate', 'tbl_tour.endDate')
                    //->get();
    //}
// app/Models/clients/Booking.php
public function getUserBookings($userid)
{
    return $this->select('tbl_booking.*', 'tbl_tour.title', 'tbl_tour.startDate', 'tbl_tour.endDate')
                ->join('tbl_tour', 'tbl_booking.tourid', '=', 'tbl_tour.tourid')
                ->where('tbl_booking.userid', $userid);
    // KHÔNG dùng ->get() ở đây
}
    /**
     * Check if booking can be cancelled
     */
    public function canBeCancelled()
{
    $allowed = ['Chờ xác nhận', 'pending', null, ''];
    return in_array($this->bookingStatus, $allowed);
}
    public function getRealStatusAttribute()
{
    return match ($this->bookingStatus) {
        'pending', 'Chờ xác nhận' => 'Chờ xác nhận',
        'confirmed', 'Đã xác nhận' => 'Đã xác nhận',
        'cancelled', 'Đã hủy'     => 'Đã hủy',
        'completed', 'Hoàn thành' => 'Hoàn thành',
        default                   => $this->bookingStatus ?? 'Chờ xác nhận',
    };
}
    public function getStatusTextAttribute()
{
    return strtoupper(str_replace(' ', ' ', $this->real_status)); 
    // hoặc viết tay cho chắc:
    return match ($this->real_status) {
        'Chờ xác nhận' => 'CHỜ XÁC NHẬN',
        'Đã xác nhận'  => 'ĐÃ XÁC NHẬN',
        'Đã hủy'       => 'ĐÃ HỦY',
        'Hoàn thành'   => 'HOÀN THÀNH',
        default        => 'CHỜ XÁC NHẬN',
    };
}

// 3. Trả về class CSS đúng
public function getStatusClassAttribute()
{
    return match ($this->real_status) {
        'Đã xác nhận' => 'confirmed',
        'Đã hủy'      => 'cancelled',
        'Hoàn thành'  => 'completed',
        default       => 'pending',
    };
}


}

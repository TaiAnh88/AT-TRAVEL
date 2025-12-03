<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $table = 'tbl_tour';
    protected $primaryKey = 'tourid';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'time',
        'description',
        'quantity',
        'priceAdult',
        'priceChild',
        'destination',
        'domain',
        'availability',
        'startDate',
        'endDate',
        'reviews'
    ];

    protected $casts = [
        'gallery' => 'array',
        'startDate' => 'date',
        'endDate' => 'date',
        'availability' => 'boolean',
        'priceAdult' => 'decimal:2',
        'priceChild' => 'decimal:2',
        'quantity' => 'integer'
    ];
// Scope để lấy tour available
    public function scopeAvailable($query)
    {
        return $query->where('availability', 1);
    }
    public function images()
    {
        return $this->hasMany(Image::class, 'tourid', 'tourid');
    }

    // Accessors
    public function getDomainTextAttribute()
    {
        return [
            'b' => 'Miền Bắc',
            't' => 'Miền Trung',
            'n' => 'Miền Nam'
        ][$this->domain] ?? 'Không xác định';
    }

    public function getDomainColorAttribute()
    {
        return [
            'b' => 'primary',
            't' => 'warning',
            'n' => 'success'
        ][$this->domain] ?? 'secondary';
    }

    public function getAvailabilityTextAttribute()
    {
        return $this->availability ? 'Còn chỗ' : 'Hết chỗ';
    }

    public function getAvailabilityColorAttribute()
    {
        return $this->availability ? 'success' : 'danger';
    }

    public function getFinalPriceAdultAttribute()
    {
        return number_format($this->priceAdult) . ' ₫';
    }

    public function getFinalPriceChildAttribute()
    {
        return number_format($this->priceChild) . ' ₫';
    }

    public function getDurationAttribute()
    {
        if ($this->startDate && $this->endDate) {
            $start = \Carbon\Carbon::parse($this->startDate);
            $end = \Carbon\Carbon::parse($this->endDate);
            return $start->diffInDays($end) + 1 . ' ngày';
        }
        return $this->time;
    }
}

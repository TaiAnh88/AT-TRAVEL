<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;

class TourImage extends Model
{
    protected $table = 'tbl_images';
    protected $fillable = ['tourid', 'imageURL'];

    public function tour()
    {
        return $this->belongsTo(Tours::class, 'tourid');
    }
}

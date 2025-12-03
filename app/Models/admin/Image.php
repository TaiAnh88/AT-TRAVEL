<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;
    protected $table = 'tbl_images';
    protected $primaryKey = 'imageid';
    public $timestamps = false;

    protected $fillable = ['tourid', 'imageURL', 'description'];

    public function tour()
    {
        return $this->belongsTo(Tour::class, 'tourid', 'tourid');
    }
}

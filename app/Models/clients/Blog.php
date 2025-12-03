<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'tbl_blog';
    protected $primaryKey = 'blog_id';
    protected $fillable = [
        'title','slug','image','description_short','description_full','author','tags','status'
    ];
}

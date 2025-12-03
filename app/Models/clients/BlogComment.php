<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $table = 'tbl_blog_comments';
    protected $primaryKey = 'comment_id';
    protected $fillable = ['blog_id','name','email','content','status'];
}

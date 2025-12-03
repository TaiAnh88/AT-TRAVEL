<?php

namespace App\Models\admin; // Sửa từ 'admin' thành 'Admin'

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\clients\User;
use App\Models\admin\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'tbl_chat';
    
    protected $primaryKey = 'chatid';
    
    public $timestamps = false;
    
    protected $fillable = [
        'userid',
        'adminid',
        'messages',
        'readStatus',
        'createdDate'
    ];

    protected $casts = [
        'messages' => 'array',
        'createdDate' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'adminid', 'adminid');
    }

    public function scopeUnread($query)
    {
        return $query->where('readStatus', 'n');
    }

    public function markAsRead()
    {
        $this->update(['readStatus' => 'y']);
    }
   
    public function up()
    {
        Schema::table('tbl_chat', function (Blueprint $table) {
            $table->boolean('has_sent_welcome')->default(false)->after('ipAddress');
            $table->boolean('has_sent_auto_tour')->default(false)->after('has_sent_welcome');
            $table->timestamp('last_customer_message_at')->nullable()->after('has_sent_auto_tour');
        });
    }

    public function down()
    {
        Schema::table('tbl_chat', function (Blueprint $table) {
            $table->dropColumn(['has_sent_welcome', 'has_sent_auto_tour', 'last_customer_message_at']);
        });
    }
}
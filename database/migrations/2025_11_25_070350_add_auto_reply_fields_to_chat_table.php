<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAutoReplyFieldsToChatTable extends Migration
{
    public function up()
    {
        Schema::table('tbl_chat', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_chat', 'has_sent_welcome')) {
                $table->boolean('has_sent_welcome')->default(false);
            }
            if (!Schema::hasColumn('tbl_chat', 'has_sent_auto_reply')) {
                $table->boolean('has_sent_auto_reply')->default(false);
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_chat', function (Blueprint $table) {
            $table->dropColumn(['has_sent_welcome', 'has_sent_auto_reply']);
        });
    }
}
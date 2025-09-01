<?php
// database/migrations/2023_01_01_000001_create_whatsapp_messages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->string('instance_id');
            $table->string('event_type');
            $table->string('message_id');
            $table->string('remote_jid');
            $table->boolean('from_me');
            $table->bigInteger('message_timestamp')->nullable();
            $table->string('push_name')->nullable();
            $table->boolean('broadcast')->default(false);
            $table->integer('status')->nullable();
            $table->text('message_content')->nullable();
            $table->string('message_type')->nullable();
            $table->json('key_data')->nullable();
            $table->json('update_data')->nullable();
            $table->json('message_data')->nullable();
            $table->json('context_info')->nullable();
            $table->timestamps();

            $table->index('instance_id');
            $table->index('message_id');
            $table->index('remote_jid');
            $table->index('event_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('whatsapp_messages');
    }
}
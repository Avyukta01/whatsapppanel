<?php
// database/migrations/2023_01_01_000002_create_whatsapp_contacts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappContactsTable extends Migration
{
    public function up()
    {
        Schema::create('whatsapp_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('instance_id');
            $table->string('contact_id');
            $table->string('notify')->nullable();
            $table->string('verified_name')->nullable();
            $table->timestamps();

            $table->index('instance_id');
            $table->index('contact_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('whatsapp_contacts');
    }
}
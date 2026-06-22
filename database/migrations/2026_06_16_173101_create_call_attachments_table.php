<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('call_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('call_record_id')->constrained('call_records')->onDelete('cascade');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->timestamps();
            
            $table->index('call_record_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('call_attachments');
    }
};
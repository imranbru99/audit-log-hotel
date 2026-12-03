<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0586_party', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('folio_no');
            $table->unsignedInteger('nights')->default(0);
            $table->string('location_name');
            $table->string('handler_name');
            $table->dateTime('window_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0586_party');
    }
};

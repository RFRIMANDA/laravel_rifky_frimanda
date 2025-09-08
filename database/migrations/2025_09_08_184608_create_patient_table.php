<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patient', function (Blueprint $table) {
            $table->id(); // ID
            $table->string('nama_pasien', 200); // Nama Pasien
            $table->string('alamat', 255);      // Alamat
            $table->string('no_telpon', 20);    // No Telpon
            $table->unsignedBigInteger('hospital_id'); // ID Rumah Sakit
            $table->timestamps();

            // Foreign key
            $table->foreign('hospital_id')
                  ->references('id')->on('hospital')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient');
    }
};

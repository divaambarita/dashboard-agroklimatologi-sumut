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
       Schema::create('iklim', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal');
    $table->string('kabupaten');
    $table->float('curah_hujan')->default(0);
    $table->float('suhu')->default(0);
    $table->float('kelembapan')->default(0);
    $table->string('wilayah')->nullable();
    $table->decimal('lat', 10, 6);
    $table->decimal('lng', 10, 6);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iklim');
    }
};

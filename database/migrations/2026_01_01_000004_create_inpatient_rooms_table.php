<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inpatient_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_name'); // e.g. Ruang Mawar 101
            $table->enum('room_class', ['VVIP', 'VIP', 'Kelas 1', 'Kelas 2', 'Kelas 3']);
            $table->integer('total_beds')->default(1);
            $table->integer('occupied_beds')->default(0);
            $table->decimal('price_per_night', 12, 2);
            $table->enum('status', ['Tersedia', 'Penuh', 'Perawatan/Maintenance'])->default('Tersedia');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_rooms');
    }
};

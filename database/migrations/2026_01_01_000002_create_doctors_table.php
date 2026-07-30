<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('polyclinic_id')->constrained('polyclinics')->onDelete('cascade');
            $table->string('name');
            $table->string('sip_number')->unique();
            $table->string('specialization');
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->enum('status', ['Aktif', 'Cuti', 'Non-Aktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};

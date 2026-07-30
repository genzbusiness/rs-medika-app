<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique(); // REG-20260731-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('polyclinic_id')->constrained('polyclinics')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->date('visit_date');
            $table->integer('queue_number');
            $table->text('complaint');
            $table->enum('payment_method', ['BPJS', 'Umum/Mandiri', 'Asuransi Swasta'])->default('Umum/Mandiri');
            $table->enum('status', ['Menunggu', 'Diperiksa', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_registrations');
    }
};

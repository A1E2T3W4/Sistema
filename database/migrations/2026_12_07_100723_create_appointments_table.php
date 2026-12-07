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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            
            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->cascadeOnDelete();

            
            $table->foreignId('specialty_id')
                ->constrained('specialties')
                ->cascadeOnDelete();

            $table->foreignId('nurse_id')
                ->constrained('nurses')
                ->cascadeOnDelete();

            
            $table->text('message')->nullable();
            $table->date('appointment_date');
            $table->time('appointment_time');

          

         

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};

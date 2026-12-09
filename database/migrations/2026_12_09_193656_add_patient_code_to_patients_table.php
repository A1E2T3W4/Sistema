<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('patient_code')->nullable()->unique()->after('id');
        });

        // Gerar códigos para pacientes que já existem
        $patients = DB::table('patients')
            ->orderBy('id')
            ->get(['id', 'created_at']);

        foreach ($patients as $patient) {

            $year = $patient->created_at
                ? date('y', strtotime($patient->created_at))
                : now()->format('y');

            $code = ($patient->id + 98) . $year;

            DB::table('patients')
                ->where('id', $patient->id)
                ->update(['patient_code' => $code]);
        }
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropUnique(['patient_code']);
            $table->dropColumn('patient_code');
        });
    }
};
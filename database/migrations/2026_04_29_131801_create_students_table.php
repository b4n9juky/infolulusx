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
        Schema::create('students', function (Blueprint $table) {

    $table->id();

    $table->string('nisn')->unique();
    $table->string('nis')->nullable();

    $table->string('no_peserta')->unique();

    $table->string('nama');

    $table->string('tempat_lahir')->nullable();

    $table->date('tanggal_lahir')->nullable();

    $table->enum('jenis_kelamin',['L','P']);

    $table->foreignId('class_id')
          ->constrained('school_classes')
          ->cascadeOnDelete();

    $table->foreignId('academic_year_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->string('foto')->nullable();

    $table->string('token_cek',20)->unique();

    $table->timestamps();

    $table->softDeletes();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

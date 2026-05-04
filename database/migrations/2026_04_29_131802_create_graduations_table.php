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
       Schema::create('graduations', function (Blueprint $table) {

   $table->id();

    $table->unsignedBigInteger('student_id')->unique();

    $table->enum('status',[
        'lulus',
        'tidak_lulus'
    ]);

    $table->decimal('nilai_akhir',5,2)->nullable();

    $table->integer('peringkat')->nullable();

    $table->text('catatan')->nullable();

    $table->date('tanggal_kelulusan');

    $table->timestamp('published_at')->nullable();

    $table->string('verification_code')->unique();

    $table->timestamps();

    $table->foreign('student_id')
      ->references('id')
      ->on('students')
      ->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('job_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('position');           // Posisi kerja
            $table->integer('quantity');          // Jumlah tenaga
            $table->string('location');           // Lokasi kerja
            $table->date('deadline');             // Batas pemenuhan

            $table->enum('status', [
                'baru',
                'proses',
                'terpenuhi'
            ])->default('baru');

            $table->integer('queue_number');      // Nomor antrian display
            $table->boolean('is_called')->default(false); // Sudah dipanggil / belum

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_requests');
    }
};

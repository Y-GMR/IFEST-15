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
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->unique();
            $table->string('institution');
            $table->string('phone');
            $table->enum('gender', ['pria', 'perempuan'])->default('pria');
            $table->date('birth_date');
            $table->string('payment')->nullable();
            $table->string('twibbon')->nullable();
            $table->string('ktm')->nullable();
            $table->string('follow_story')->nullable();
            $table->enum('status', ['pending', 'revision', 'verified'])
                ->default('pending');
            $table->string('status_note')->default('Terima kasih telah mendaftar. Silakan cek pengumuman untuk bergabung ke grup WhatsApp dan jangan lupa mengisi berkas pendaftaran.');
            $table->enum('presence', ['absent', 'present'])->default('present');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};

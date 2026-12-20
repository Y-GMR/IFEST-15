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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('institution');
            $table->string('address')->nullable();
            $table->enum('competition', ['wdc', 'ctf']);
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('teacher_name')->nullable();
            $table->string('teacher_phone')->nullable();
            $table->string('link_proj')->nullable();
            $table->string('link_deploy')->nullable();
            $table->string('payment')->nullable();
            $table->string('follow_story_twibbon')->nullable();
            $table->string('ktm')->nullable();
            $table->string('student_card')->nullable();
            $table->string('approval_letter')->nullable();
            $table->enum('status', ['pending', 'revision', 'verified'])
                ->default('pending');
            $table->string('status_note')->default('Terima kasih telah mendaftar. Silakan cek pengumuman untuk bergabung ke grup WhatsApp dan jangan lupa mengisi berkas pendaftaran.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};

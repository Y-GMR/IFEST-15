<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sandboxes', function (Blueprint $table) {
            // Peserta lama belum memiliki data kelas.
            $table->unsignedTinyInteger('grade')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sandboxes', function (Blueprint $table) {
            $table->dropColumn('grade');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sandboxes', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['payment', 'twibbon', 'ktm', 'follow_story'],
                fn (string $column) => Schema::hasColumn('sandboxes', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }

    public function down(): void
    {
        Schema::table('sandboxes', function (Blueprint $table) {
            if (!Schema::hasColumn('sandboxes', 'payment')) {
                $table->string('payment')->nullable();
            }
            if (!Schema::hasColumn('sandboxes', 'twibbon')) {
                $table->string('twibbon')->nullable();
            }
            if (!Schema::hasColumn('sandboxes', 'ktm')) {
                $table->string('ktm')->nullable();
            }
            if (!Schema::hasColumn('sandboxes', 'follow_story')) {
                $table->string('follow_story')->nullable();
            }
        });
    }
};

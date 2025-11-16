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
        if (Schema::hasTable('project_comments')) {
            Schema::table('project_comments', function (Blueprint $table) {
                $table->boolean('is_read')->default(false)->after('comment');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('project_comments', 'is_read')) {
            Schema::table('project_comments', function (Blueprint $table) {
                $table->dropColumn('is_read');
            });
        }
    }
};

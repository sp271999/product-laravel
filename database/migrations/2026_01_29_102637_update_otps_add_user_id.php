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
        Schema::table('otps', function (Blueprint $table) {

            // 1️⃣ Remove mobile column
            if (Schema::hasColumn('otps', 'mobile')) {
                $table->dropColumn('mobile');
            }

            // 2️⃣ Add user_id foreign key
            if (!Schema::hasColumn('otps', 'user_id')) {
                $table->foreignId('user_id')
                      ->after('id')
                      ->constrained()
                      ->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otps', function (Blueprint $table) {

            // Drop FK first
            if (Schema::hasColumn('otps', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            // Re-add mobile if rollback
            if (!Schema::hasColumn('otps', 'mobile')) {
                $table->string('mobile')->nullable();
            }
        });
    }
};
 
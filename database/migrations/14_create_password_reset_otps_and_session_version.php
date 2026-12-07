<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('password_reset_otps')) {
            Schema::create('password_reset_otps', function (Blueprint $table) {
                $table->id();
                $table->string('email')->index();
                $table->string('otp_hash', 64);
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('expires_at');
                $table->timestamp('used_at')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'session_version')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('session_version')->default(1)->after('isActive');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_otps');

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'session_version')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('session_version');
            });
        }
    }
};

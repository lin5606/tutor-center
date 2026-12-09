<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tai_khoan') || Schema::hasColumn('tai_khoan', 'remember_token')) {
            return;
        }

        Schema::table('tai_khoan', function (Blueprint $table) {
            $table->rememberToken();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('tai_khoan') || !Schema::hasColumn('tai_khoan', 'remember_token')) {
            return;
        }

        Schema::table('tai_khoan', function (Blueprint $table) {
            $table->dropRememberToken();
        });
    }
};

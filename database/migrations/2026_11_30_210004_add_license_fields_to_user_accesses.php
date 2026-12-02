<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_accesses', function (Blueprint $table) {
            if (!Schema::hasColumn('user_accesses', 'machine_id')) {
                $table->string('machine_id', 64)->nullable();
            }
            if (!Schema::hasColumn('user_accesses', 'activated_at')) {
                $table->timestamp('activated_at')->nullable();
            }
            if (!Schema::hasColumn('user_accesses', 'reset_count')) {
                $table->integer('reset_count')->default(0);
            }
            if (!Schema::hasColumn('user_accesses', 'max_resets')) {
                $table->integer('max_resets')->default(3);
            }
            if (!Schema::hasColumn('user_accesses', 'last_reset_at')) {
                $table->timestamp('last_reset_at')->nullable();
            }
            if (!Schema::hasColumn('user_accesses', 'expires_at')) {
                $table->timestamp('expires_at')->nullable();
            }
            if (!Schema::hasColumn('user_accesses', 'download_count')) {
                $table->integer('download_count')->default(0);
            }
            if (!Schema::hasColumn('user_accesses', 'max_downloads')) {
                $table->integer('max_downloads')->default(5);
            }
            if (!Schema::hasColumn('user_accesses', 'last_downloaded_at')) {
                $table->timestamp('last_downloaded_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_accesses', function (Blueprint $table) {
            $columns = [
                'machine_id', 'activated_at',
                'reset_count', 'max_resets', 'last_reset_at',
                'expires_at',
                'download_count', 'max_downloads', 'last_downloaded_at',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('user_accesses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
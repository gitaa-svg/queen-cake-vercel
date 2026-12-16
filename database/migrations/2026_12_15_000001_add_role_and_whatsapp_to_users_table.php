<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan')->after('email');
            }

            if (!Schema::hasColumn('users', 'no_whatsapp')) {
                $table->string('no_whatsapp', 20)->nullable()->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('users', 'role')) {
                $columnsToDrop[] = 'role';
            }

            if (Schema::hasColumn('users', 'no_whatsapp')) {
                $columnsToDrop[] = 'no_whatsapp';
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
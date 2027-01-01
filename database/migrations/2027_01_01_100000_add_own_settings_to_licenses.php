<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pengaturan per kunci untuk lisensi yang dibuat admin. Kunci pembeli membiarkannya kosong dan mengikuti produknya. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->string('owner_name', 100)->nullable()->after('user_id');
            $table->unsignedSmallInteger('max_devices')->nullable()->after('owner_name');
            $table->string('duration', 20)->nullable()->after('max_devices');
        });
    }

    public function down(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->dropColumn(['owner_name', 'max_devices', 'duration']);
        });
    }
};

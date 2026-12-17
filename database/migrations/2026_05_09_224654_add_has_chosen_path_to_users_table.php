<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('has_chosen_path')->default(false)->after('registration_path');
        });

        // User yang sudah daftar manual dianggap sudah pilih jalur
        DB::table('users')->whereNotNull('registration_path')->update(['has_chosen_path' => true]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('has_chosen_path');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->string('academic_year')->nullable()->after('institution_short_name');
        });

        DB::table('web_settings')->update(['academic_year' => '2025/2026']);
    }

    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn('academic_year');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->longText('acceptance_letter_content')->nullable()->after('payment_name');
            $table->longText('kip_letter_content')->nullable()->after('acceptance_letter_content');
            $table->string('acceptance_letter_director_name')->nullable()->after('kip_letter_content');
            $table->string('acceptance_letter_director_title')->nullable()->after('acceptance_letter_director_name');
            $table->string('kip_letter_manager_name')->nullable()->after('acceptance_letter_director_title');
            $table->string('kip_letter_manager_nuptk')->nullable()->after('kip_letter_manager_name');
            $table->string('kip_letter_city')->nullable()->after('kip_letter_manager_nuptk');
        });
    }

    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn([
                'acceptance_letter_content',
                'kip_letter_content',
                'acceptance_letter_director_name',
                'acceptance_letter_director_title',
                'kip_letter_manager_name',
                'kip_letter_manager_nuptk',
                'kip_letter_city',
            ]);
        });
    }
};

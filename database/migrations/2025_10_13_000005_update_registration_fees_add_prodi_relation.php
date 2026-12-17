<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('registration_fees', function (Blueprint $table) {
            // Add foreign key to prodi table
            $table->unsignedBigInteger('prodi_id')->nullable()->after('id');
            $table->foreign('prodi_id')->references('id')->on('prodi')->onDelete('cascade');
            
            // Make program_name and program_code nullable since we'll get them from prodi
            $table->string('program_name')->nullable()->change();
            $table->string('program_code')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('registration_fees', function (Blueprint $table) {
            $table->dropForeign(['prodi_id']);
            $table->dropColumn('prodi_id');
            
            // Revert program_name and program_code to required
            $table->string('program_name')->nullable(false)->change();
        });
    }
};
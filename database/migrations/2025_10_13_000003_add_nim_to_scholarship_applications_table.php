<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->string('nim')->nullable()->after('kip_whatsapp');
            $table->timestamp('nim_assigned_at')->nullable()->after('nim');
            $table->foreignId('nim_assigned_by')->nullable()->constrained('users')->after('nim_assigned_at');
        });
    }

    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->dropForeign(['nim_assigned_by']);
            $table->dropColumn(['nim', 'nim_assigned_at', 'nim_assigned_by']);
        });
    }
};
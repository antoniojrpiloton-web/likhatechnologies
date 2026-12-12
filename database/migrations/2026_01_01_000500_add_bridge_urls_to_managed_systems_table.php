<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('managed_systems', function (Blueprint $table) {
            $table->string('monitor_api_url')->nullable()->after('health_url');
            $table->string('sso_url')->nullable()->after('monitor_api_url');
        });
    }

    public function down(): void
    {
        Schema::table('managed_systems', function (Blueprint $table) {
            $table->dropColumn(['monitor_api_url', 'sso_url']);
        });
    }
};

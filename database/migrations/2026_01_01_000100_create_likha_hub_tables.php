<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('managed_systems', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('SaaS Platform');
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('base_url');
            $table->string('health_url');
            $table->string('telemetry_api_key', 80)->unique();
            $table->string('status', 24)->default('operational'); // operational, degraded, down, maintenance
            $table->unsignedInteger('last_response_ms')->nullable();
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamp('ssl_expires_at')->nullable();
            $table->decimal('uptime_30d', 5, 2)->default(100.00);
            $table->boolean('is_public')->default(true);
            $table->boolean('monitoring_enabled')->default(true);
            $table->string('accent_color', 20)->default('#1D4ED8');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('health_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->boolean('is_up')->default(false);
            $table->unsignedInteger('response_time_ms')->default(0);
            $table->boolean('ssl_valid')->nullable();
            $table->timestamp('ssl_expires_at')->nullable();
            $table->string('error_message', 500)->nullable();
            $table->timestamp('checked_at')->index();
            $table->timestamps();
        });

        Schema::create('system_telemetry', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('active_tenants')->default(0);
            $table->unsignedInteger('total_users')->default(0);
            $table->unsignedInteger('online_terminals')->default(0);
            $table->unsignedInteger('daily_transactions')->default(0);
            $table->decimal('daily_revenue', 14, 2)->default(0);
            $table->unsignedInteger('active_subscriptions')->default(0);
            $table->unsignedInteger('expiring_soon_count')->default(0);
            $table->unsignedInteger('queue_pending')->default(0);
            $table->unsignedInteger('failed_jobs')->default(0);
            $table->decimal('disk_used_pct', 5, 2)->nullable();
            $table->decimal('memory_used_pct', 5, 2)->nullable();
            $table->decimal('cpu_load', 5, 2)->nullable();
            $table->string('php_version', 32)->nullable();
            $table->string('laravel_version', 32)->nullable();
            $table->json('extra_metrics')->nullable();
            $table->timestamp('reported_at')->index();
            $table->timestamps();
        });

        Schema::create('system_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->string('severity', 20)->default('warning'); // info, warning, critical
            $table->string('source', 30)->default('uptime'); // uptime, error_log, server, telemetry, manual
            $table->string('title');
            $table->text('message')->nullable();
            $table->json('context')->nullable();
            $table->string('status', 24)->default('open'); // open, investigating, resolved
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('software_releases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->string('platform', 30); // windows_exe, android_apk, android_aab, macos, linux
            $table->string('version', 40);
            $table->unsignedInteger('build_number')->default(1);
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->string('sha256_checksum', 64)->nullable();
            $table->text('release_notes')->nullable();
            $table->boolean('is_latest')->default(true);
            $table->boolean('is_mandatory')->default(false);
            $table->boolean('is_public')->default(true);
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('software_release_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('downloaded_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_logs');
        Schema::dropIfExists('software_releases');
        Schema::dropIfExists('system_incidents');
        Schema::dropIfExists('system_telemetry');
        Schema::dropIfExists('health_checks');
        Schema::dropIfExists('managed_systems');
    }
};

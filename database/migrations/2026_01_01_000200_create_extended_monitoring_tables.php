<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('system_telemetry', function (Blueprint $table) {
            $table->unsignedInteger('db_connections')->nullable()->after('cpu_load');
            $table->decimal('db_size_mb', 10, 2)->nullable()->after('db_connections');
            $table->unsignedInteger('db_slow_queries')->default(0)->after('db_size_mb');
            $table->decimal('cache_hit_rate', 5, 2)->nullable()->after('db_slow_queries');
            $table->timestamp('last_backup_at')->nullable()->after('cache_hit_rate');
            $table->decimal('last_backup_size_mb', 10, 2)->nullable()->after('last_backup_at');
            $table->string('last_backup_status', 24)->nullable()->after('last_backup_size_mb');
            $table->string('app_version', 40)->nullable()->after('laravel_version');
            $table->json('active_app_versions')->nullable()->after('app_version');
        });

        Schema::create('cron_monitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('schedule_expression', 64)->default('*/5 * * * *');
            $table->unsignedInteger('expected_interval_minutes')->default(60);
            $table->unsignedInteger('grace_minutes')->default(10);
            $table->string('ping_token', 64)->unique();
            $table->string('last_status', 20)->default('pending'); // pending, ok, late, failed
            $table->timestamp('last_ping_at')->nullable();
            $table->unsignedInteger('last_duration_ms')->nullable();
            $table->text('last_output')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['managed_system_id', 'slug']);
        });

        Schema::create('error_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->string('platform', 30)->default('web'); // web, api, worker, windows_exe, android_apk
            $table->string('app_version', 40)->nullable();
            $table->string('level', 20)->default('error'); // warning, error, critical, crash
            $table->string('exception_class', 200)->nullable();
            $table->string('message', 1000);
            $table->string('file', 500)->nullable();
            $table->unsignedInteger('line')->nullable();
            $table->longText('stack_trace')->nullable();
            $table->string('fingerprint', 64)->index();
            $table->unsignedInteger('occurrences')->default(1);
            $table->timestamp('first_seen_at');
            $table->timestamp('last_seen_at')->index();
            $table->string('user_identifier', 120)->nullable();
            $table->json('device_info')->nullable();
            $table->json('context')->nullable();
            $table->string('status', 24)->default('open'); // open, acknowledged, resolved
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_system_id')->constrained()->cascadeOnDelete();
            $table->string('backup_type', 30)->default('database'); // database, files, full
            $table->string('storage_disk', 60)->default('local');
            $table->string('file_name')->nullable();
            $table->decimal('size_mb', 10, 2)->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->string('status', 20)->default('success'); // success, warning, failed
            $table->text('notes')->nullable();
            $table->timestamp('ran_at')->index();
            $table->timestamps();
        });

        Schema::create('alert_channels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 24); // email, telegram, discord, webhook
            $table->json('config');
            $table->string('min_severity', 20)->default('warning'); // info, warning, critical
            $table->boolean('is_enabled')->default(true);
            $table->timestamp('last_sent_at')->nullable();
            $table->string('last_error', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_channels');
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('error_logs');
        Schema::dropIfExists('cron_monitors');

        Schema::table('system_telemetry', function (Blueprint $table) {
            $table->dropColumn([
                'db_connections',
                'db_size_mb',
                'db_slow_queries',
                'cache_hit_rate',
                'last_backup_at',
                'last_backup_size_mb',
                'last_backup_status',
                'app_version',
                'active_app_versions',
            ]);
        });
    }
};

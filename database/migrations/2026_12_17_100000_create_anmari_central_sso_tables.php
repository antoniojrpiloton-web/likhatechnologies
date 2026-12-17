<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('anmari_sso_identities')) {
            Schema::create('anmari_sso_identities', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('email', 160)->unique();
                $table->string('phone', 40)->nullable()->index();
                $table->string('name', 120);
                $table->string('business_name', 160)->nullable();
                $table->unsignedBigInteger('external_tenant_id')->nullable()->index();
                $table->string('password')->nullable();
                $table->string('quick_pin_hash')->nullable();
                $table->string('google_id', 120)->nullable()->index();
                $table->string('avatar', 500)->nullable();
                $table->string('status', 24)->default('active'); // active, suspended
                $table->timestamp('last_login_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('anmari_sso_tokens')) {
            Schema::create('anmari_sso_tokens', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('identity_id')->index();
                $table->string('token_hash', 64)->unique();
                $table->string('app_key', 40)->default('hub');
                $table->string('device_name', 120)->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->index();
                $table->timestamp('revoked_at')->nullable();
                $table->timestamps();

                $table->foreign('identity_id')
                    ->references('id')
                    ->on('anmari_sso_identities')
                    ->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('anmari_sso_app_access')) {
            Schema::create('anmari_sso_app_access', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('identity_id')->index();
                $table->string('app_key', 40); // retail_pos, resto_cafe, desktop_pos, web_portal
                $table->boolean('is_enabled')->default(true);
                $table->string('restriction_reason', 255)->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();

                $table->unique(['identity_id', 'app_key'], 'anmari_central_sso_access_unique');
                $table->foreign('identity_id')
                    ->references('id')
                    ->on('anmari_sso_identities')
                    ->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('anmari_sso_handoffs')) {
            Schema::create('anmari_sso_handoffs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('identity_id')->index();
                $table->string('source_app', 40)->default('retail_pos');
                $table->string('target_app', 40);
                $table->string('code_hash', 64)->unique();
                $table->timestamp('expires_at')->index();
                $table->timestamp('used_at')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();

                $table->foreign('identity_id')
                    ->references('id')
                    ->on('anmari_sso_identities')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('anmari_sso_handoffs');
        Schema::dropIfExists('anmari_sso_app_access');
        Schema::dropIfExists('anmari_sso_tokens');
        Schema::dropIfExists('anmari_sso_identities');
    }
};

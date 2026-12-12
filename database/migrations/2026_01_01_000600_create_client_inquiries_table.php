<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('company', 150)->nullable();
            $table->string('contact', 150);
            $table->string('interest', 120);
            $table->text('message');
            $table->string('status', 24)->default('new'); // new, contacted, closed
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_inquiries');
    }
};

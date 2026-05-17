<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitors', function (Blueprint $table) {
            $table->id();
            $table->string('url')->unique();
            $table->unsignedSmallInteger('check_interval')->default(5);
            $table->unsignedSmallInteger('threshold')->default(3);
            $table->string('status', 20)->default('pending');
            $table->timestamp('last_checked_at')->nullable();
            $table->decimal('uptime_percentage', 5, 1)->nullable();
            $table->unsignedSmallInteger('consecutive_failures')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitors');
    }
};

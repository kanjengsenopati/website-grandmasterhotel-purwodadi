<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('web_visits', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->nullable();
            $table->string('location')->nullable();
            $table->string('browser')->nullable();
            $table->string('device')->nullable();
            $table->string('path')->default('/');
            $table->text('user_agent')->nullable();
            $table->timestamp('visited_at')->useCurrent()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('web_visits');
    }
};

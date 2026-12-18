<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('web_visits') || Schema::hasColumn('web_visits', 'isp')) {
            return;
        }

        Schema::table('web_visits', function (Blueprint $table) {
            $table->string('isp')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('web_visits') || ! Schema::hasColumn('web_visits', 'isp')) {
            return;
        }

        Schema::table('web_visits', function (Blueprint $table) {
            $table->dropColumn('isp');
        });
    }
};

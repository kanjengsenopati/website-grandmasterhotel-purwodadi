<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('virtual_tour_scenes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Umum');
            $table->string('panorama_image');
            $table->text('description')->nullable();
            $table->float('initial_yaw')->default(0);
            $table->float('initial_pitch')->default(0);
            $table->json('hotspots')->nullable();
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('Deluxe');
            $table->unsignedBigInteger('price_per_night')->default(0);
            $table->unsignedInteger('size_sqm')->default(32);
            $table->unsignedInteger('max_guests')->default(2);
            $table->string('bed_type')->default('King Bed');
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->json('amenities')->nullable();
            $table->json('images')->nullable();
            $table->foreignId('virtual_tour_scene_id')->nullable()->constrained('virtual_tour_scenes')->nullOnDelete();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('mice_venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->default('ballroom'); // ballroom, meeting, wedding
            $table->unsignedInteger('capacity_theater')->default(100);
            $table->unsignedInteger('capacity_banquet')->default(80);
            $table->unsignedBigInteger('price_start')->default(0);
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->json('images')->nullable();
            $table->foreignId('virtual_tour_scene_id')->nullable()->constrained('virtual_tour_scenes')->nullOnDelete();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('dining_venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('opening_hours')->default('06:00 - 22:00 WIB');
            $table->string('cuisine_type')->default('Nusantara & Internasional');
            $table->text('description')->nullable();
            $table->json('signature_menus')->nullable();
            $table->json('images')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('pool'); // pool, waterpark, spa, gym, parking
            $table->string('opening_hours')->default('07:00 - 21:00 WIB');
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('badge')->default('Penawaran Spesial');
            $table->string('price_label')->nullable();
            $table->date('valid_until')->nullable();
            $table->text('description')->nullable();
            $table->text('terms')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('Hotel');
            $table->string('image');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('guest_origin')->default('Purwodadi');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('comment');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('inquiry_type')->default('room'); // room, mice, dining, promo, general
            $table->string('reference_name')->nullable();
            $table->string('guest_name');
            $table->string('guest_phone');
            $table->string('guest_email')->nullable();
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->unsignedInteger('guests_count')->default(2);
            $table->text('notes')->nullable();
            $table->string('status')->default('baru'); // baru, dihubungi, terkonfirmasi, batal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('dining_venues');
        Schema::dropIfExists('mice_venues');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('virtual_tour_scenes');
        Schema::dropIfExists('site_settings');
    }
};

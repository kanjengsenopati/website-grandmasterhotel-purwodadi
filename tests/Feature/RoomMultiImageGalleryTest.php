<?php

namespace Tests\Feature;

use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomMultiImageGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_detail_displays_all_uploaded_images_in_four_column_grid(): void
    {
        $room = Room::query()->create([
            'name' => 'Superior King Room',
            'slug' => 'superior-king-room',
            'category' => 'Deluxe',
            'price_per_night' => 650000,
            'size_sqm' => 28,
            'max_guests' => 2,
            'bed_type' => 'King Bed',
            'images' => [
                'rooms/superior-1.jpg',
                'rooms/superior-2.jpg',
                'rooms/superior-3.jpg',
                'rooms/superior-4.jpg',
            ],
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $this->assertCount(4, $room->gallery_images);
        $this->assertStringEndsWith('/storage/rooms/superior-1.jpg', $room->gallery_images[0]);
        $this->assertStringEndsWith('/storage/rooms/superior-2.jpg', $room->gallery_images[1]);
        $this->assertStringEndsWith('/storage/rooms/superior-3.jpg', $room->gallery_images[2]);
        $this->assertStringEndsWith('/storage/rooms/superior-4.jpg', $room->gallery_images[3]);

        $response = $this->get(route('hotel.room.detail', $room->slug));
        $response->assertOk();
        $response->assertSee('sm:grid-cols-4', false);
        $response->assertSee('/storage/rooms/superior-1.jpg', false);
        $response->assertSee('/storage/rooms/superior-2.jpg', false);
        $response->assertSee('/storage/rooms/superior-3.jpg', false);
        $response->assertSee('/storage/rooms/superior-4.jpg', false);
    }
}

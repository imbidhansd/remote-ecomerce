<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Shop;
use App\Models\Service;
use App\Models\ServiceMenuItem;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Seed a few services with menu items; each belongs to a different provider category
        $demoServices = [
            [
                'title' => "Men's Cut & Style",
                'description' => 'Professional barber services including cut, style and finish.',
                'price_from' => 29.00,
                'avg_rating' => 4.9,
                'category_name' => 'Beauty & Wellness',
                'items' => [
                    ['title' => 'Intro Call', 'description' => 'Conflict check & scope intro.', 'price' => null, 'duration_minutes' => 15],
                    ['title' => 'Consultation', 'description' => 'Paid consult; advice, next steps.', 'price' => 150, 'duration_minutes' => 60],
                    ['title' => 'Cut & Style', 'description' => 'Classic or modern style with finish.', 'price' => 35, 'duration_minutes' => 45],
                ],
            ],
            [
                'title' => 'Mobile Oil Change',
                'description' => 'On-site oil change and filter replacement.',
                'price_from' => 59.00,
                'avg_rating' => 4.7,
                'category_name' => 'Auto & Repair',
                'items' => [
                    ['title' => 'Synthetic Oil Change', 'description' => 'Full synthetic oil (up to 5L) and filter.', 'price' => 89, 'duration_minutes' => 60],
                    ['title' => 'Basic Oil Change', 'description' => 'Conventional oil (up to 5L) and filter.', 'price' => 59, 'duration_minutes' => 45],
                ],
            ],
            [
                'title' => 'Home Cleaning Service',
                'description' => 'Professional home cleaning with eco-friendly products.',
                'price_from' => 80.00,
                'avg_rating' => 4.8,
                'category_name' => 'Home Services',
                'items' => [
                    ['title' => 'Studio Clean', 'description' => 'Studio or 1-bedroom cleaning.', 'price' => 80, 'duration_minutes' => 120],
                    ['title' => 'Deep Clean', 'description' => 'Deep clean for kitchens and bathrooms.', 'price' => 150, 'duration_minutes' => 180],
                ],
            ],
        ];

        foreach ($demoServices as $idx => $data) {
            // Create/find a distinct provider user for this category
            $email = Str::slug($data['category_name']).'@example.com';
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $data['category_name'].' Provider',
                    'user_type' => 'service_provider',
                    'vendor_type' => 'vendor_5',
                    // Use the shared bcrypt hash for all seeded users
                    'password' => '$2a$12$S5s8QY7uJyZ3V2GvOJUuROJ0NH2Lgq1zZNH1PNoEJVuG331eW8V2W',
                    'email_verified_at' => now(),
                ]
            );

            // Ensure a shop exists and set the service_category (after migration adds the column)
            $shop = Shop::firstOrNew(['user_id' => $user->id]);
            $shop->user_id = $user->id;
            $shop->service_category = $data['category_name'];
            $shop->save();

            $slug = \Illuminate\Support\Str::slug($data['title']) ?: 'service-'.$idx;
            $service = Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $user->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'price_from' => $data['price_from'],
                    'avg_rating' => $data['avg_rating'],
                    'is_active' => true,
                ]
            );

            // Recreate menu items idempotently: delete and insert to keep order
            $service->menuItems()->delete();
            $sort = 1;
            foreach ($data['items'] as $item) {
                ServiceMenuItem::create([
                    'service_id' => $service->id,
                    'title' => $item['title'],
                    'description' => $item['description'] ?? null,
                    'price' => $item['price'],
                    'duration_minutes' => $item['duration_minutes'] ?? null,
                    'is_active' => true,
                    'sort_order' => $sort++,
                ]);
            }
        }
    }
}

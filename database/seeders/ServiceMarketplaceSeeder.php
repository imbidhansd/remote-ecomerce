<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Shop;
use App\Models\Service;

class ServiceMarketplaceSeeder extends Seeder
{
    /**
     * Create 5 demo services for each active service category and register images.
     *
     * Notes:
     * - Images are created as uploads with an external_link to picsum.photos so
     *   the frontend helper `uploaded_asset()` will return a usable URL.
     * - The seeder is idempotent where reasonable (users/services keyed by slug/email).
     */
    public function run(): void
    {
        $titles = [];
        $prices = [];
        $descriptions = [];
        $categories = [];
        $imageUploadIds = [];

        $serviceCategories = ServiceCategory::where('status', 1)->get();
        if ($serviceCategories->isEmpty()) {
            $this->command->info('No active service categories found. Skipping ServiceMarketplaceSeeder.');
            return;
        }

        foreach ($serviceCategories as $category) {
            // Create or reuse a demo provider user for this category
            $providerEmail = Str::slug($category->name) . '+service@example.com';
            $user = User::updateOrCreate(
                ['email' => $providerEmail],
                [
                    'name' => $category->name . ' Provider',
                    'user_type' => 'service_provider',
                    'vendor_type' => 'vendor_5',
                    // Use a stable bcrypt hash so seeding is non-interactive
                    'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaFgeFh4p7r6uZq8i1oJf6QmY6a', // password
                    'email_verified_at' => now(),
                ]
            );

            // Ensure a Shop exists for the provider (used by some UI)
            $shop = Shop::firstOrNew(['user_id' => $user->id]);
            $shop->user_id = $user->id;
            $shop->service_category = $category->name;
            $shop->save();

            // Create 5 services for this category
            for ($i = 1; $i <= 5; $i++) {
                $title = trim($category->name . ' Service ' . $i);
                $slug = Service::generateUniqueSlug($title);

                $service = Service::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'user_id' => $user->id,
                        'title' => $title,
                        'slug' => $slug,
                        'description' => "Professional {$category->name} offering: {$title}.",
                        'policies' => null,
                        'price_from' => round(rand(15, 200), 2),
                        'avg_rating' => round(rand(40, 50) / 10, 1),
                        'is_active' => true,
                    ]
                );

                // Register an upload that points to a free picsum image (external_link)
                // Use slug + index so each service gets a unique image
                $externalUrl = 'https://picsum.photos/seed/' . urlencode($slug . '-' . $i) . '/800/600';
                $uploadId = DB::table('uploads')->insertGetId([
                    'file_original_name' => $title . ' image',
                    'file_name' => '',
                    'user_id' => $user->id,
                    'file_size' => 0,
                    'extension' => 'jpg',
                    'type' => 'image',
                    'external_link' => $externalUrl,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Prepare settings arrays used by the service landing page
                $titles[] = $title;
                $prices[] = '$' . number_format($service->price_from, 0);
                $descriptions[] = Str::limit($service->description, 100);
                $categories[] = $category->name;
                $imageUploadIds[] = $uploadId;
            }
        }

        // Persist assembled arrays into business_settings so the frontend service page shows them
        if (!empty($titles)) {
            DB::table('business_settings')->updateOrInsert(
                ['type' => 'service_services_title'],
                ['value' => json_encode($titles), 'updated_at' => now(), 'created_at' => now()]
            );
            DB::table('business_settings')->updateOrInsert(
                ['type' => 'service_service_price'],
                ['value' => json_encode($prices), 'updated_at' => now(), 'created_at' => now()]
            );
            DB::table('business_settings')->updateOrInsert(
                ['type' => 'service_service_description'],
                ['value' => json_encode($descriptions), 'updated_at' => now(), 'created_at' => now()]
            );
            DB::table('business_settings')->updateOrInsert(
                ['type' => 'service_service_category'],
                ['value' => json_encode($categories), 'updated_at' => now(), 'created_at' => now()]
            );
            // Images are language-specific in the admin UI; store under English ('en')
            DB::table('business_settings')->updateOrInsert(
                ['type' => 'service_services_iamge', 'lang' => 'en'],
                ['value' => json_encode($imageUploadIds), 'updated_at' => now(), 'created_at' => now()]
            );
        }

        $this->command->info('ServiceMarketplaceSeeder completed: created services and settings.');
    }
}



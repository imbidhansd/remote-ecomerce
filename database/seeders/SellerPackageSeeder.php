<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SellerPackageSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now()->toDateTimeString();
        $packages = [
            [
                'name' => 'Rise (Free)',
                'type' => 'Entry Plan',
                'slug' => 'free-package',
                'pricing_mode' => 'Free to join',
                'commission_rate' => 15.00,
                'details' => 'Onboard easily, get listed fast. Platform earns margin to offset free access.',
                'price' => 0.00,
                'product_upload_limit' => 100,
                'duration' => 365,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Pro',
                'type' => 'Paid',
                'slug' => 'pro-package',
                'pricing_mode' => 'Subscription',
                'commission_rate' => 12.00,
                'details' => 'Core business users; unlock analytics, bookings, and reduced commission.',
                'price' => 20.00,
                'product_upload_limit' => 150,
                'duration' => 365,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Elite',
                'type' => 'Paid',
                'slug' => 'elit-package',
                'pricing_mode' => 'Subscription',
                'commission_rate' => 10.00,
                'details' => 'Established providers scaling up with more listings and exposure.',
                'price' => 30.00,
                'product_upload_limit' => 200,
                'duration' => 365,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Legend',
                'type' => 'Premium',
                'slug' => 'legend-package',
                'pricing_mode' => 'subscription',
                'commission_rate' => 8.00,
                'details' => 'High-performance brands or multi-location providers; includes featured spots, banners, and brand tools.',
                'price' => 40.00,
                'product_upload_limit' => 250,
                'duration' => 365,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($packages as $pkg) {
            // Insert or update by unique slug to make seeder idempotent
            DB::table('seller_packages')->updateOrInsert(
                ['slug' => $pkg['slug']],
                $pkg
            );
        }
    }
}

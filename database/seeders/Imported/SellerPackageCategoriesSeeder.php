<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SellerPackageCategoriesSeeder extends Seeder
{
    public function run()
    {
        // Seed seller_package_categories with current dump data
    DB::table('seller_package_categories')->upsert([
            [
                'id' => 1,
                'name' => 'Free (Starter)',
                'details' => "A limited-time entry option to help new vendors join quickly, showcase products and\r\nservices, and begin building presence on Bumppa. Higher commissions apply until you\u2019re ready\r\nto scale into a paid package with stronger benefits.",
                'status' => 1,
                'parent_id' => null,
                'created_at' => '2025-11-08 14:58:27',
                'updated_at' => '2025-11-08 14:58:27'
            ],
            [
                'id' => 2,
                'name' => 'Indie (Small Business Track)',
                'details' => 'For local shops, startups, and growing side hustles moving into professional e-commerce.',
                'status' => 1,
                'parent_id' => null,
                'created_at' => '2025-11-08 14:58:47',
                'updated_at' => '2025-11-08 14:58:47'
            ],
            [
                'id' => 3,
                'name' => 'Indie Basic',
                'details' => null,
                'status' => 1,
                'parent_id' => 2,
                'created_at' => '2025-11-08 14:59:06',
                'updated_at' => '2025-11-08 14:59:06'
            ],
            [
                'id' => 4,
                'name' => 'Indie Pro',
                'details' => null,
                'status' => 1,
                'parent_id' => 2,
                'created_at' => '2025-11-08 14:59:34',
                'updated_at' => '2025-11-08 14:59:34'
            ],
            [
                'id' => 5,
                'name' => 'Indie Advanced',
                'details' => null,
                'status' => 1,
                'parent_id' => 2,
                'created_at' => '2025-11-08 14:59:48',
                'updated_at' => '2025-11-08 14:59:48'
            ],
            [
                'id' => 6,
                'name' => 'Influencer (Creator & Growth Track)',
                'details' => "For creators, personal brands, and fast-growing vendors who thrive on visibility and\r\nengagement.",
                'status' => 1,
                'parent_id' => null,
                'created_at' => '2025-11-08 15:00:09',
                'updated_at' => '2025-11-08 15:00:09'
            ],
            [
                'id' => 7,
                'name' => 'Influencer Basic',
                'details' => null,
                'status' => 1,
                'parent_id' => 6,
                'created_at' => '2025-11-08 15:00:24',
                'updated_at' => '2025-11-08 15:00:24'
            ],
            [
                'id' => 8,
                'name' => 'Influencer Pro',
                'details' => null,
                'status' => 1,
                'parent_id' => 6,
                'created_at' => '2025-11-08 15:00:42',
                'updated_at' => '2025-11-08 15:00:42'
            ],
            [
                'id' => 9,
                'name' => 'Influencer Advanced',
                'details' => null,
                'status' => 1,
                'parent_id' => 6,
                'created_at' => '2025-11-08 15:01:01',
                'updated_at' => '2025-11-08 15:01:01'
            ],
            [
                'id' => 10,
                'name' => 'Iconic (Professional Vendor Track)',
                'details' => "For established businesses and regional leaders that need scale, data, and deeper support.",
                'status' => 1,
                'parent_id' => null,
                'created_at' => '2025-11-08 15:01:17',
                'updated_at' => '2025-11-08 15:01:17'
            ],
            [
                'id' => 11,
                'name' => 'Iconic Core',
                'details' => null,
                'status' => 1,
                'parent_id' => 10,
                'created_at' => '2025-11-08 15:01:28',
                'updated_at' => '2025-11-08 15:01:28'
            ],
            [
                'id' => 12,
                'name' => 'Iconic Premier',
                'details' => null,
                'status' => 1,
                'parent_id' => 10,
                'created_at' => '2025-11-08 15:01:43',
                'updated_at' => '2025-11-08 15:01:43'
            ],
            [
                'id' => 13,
                'name' => 'Iconic Ultimate',
                'details' => null,
                'status' => 1,
                'parent_id' => 10,
                'created_at' => '2025-11-08 15:01:55',
                'updated_at' => '2025-11-08 15:01:55'
            ],
            [
                'id' => 14,
                'name' => 'Celebrity / Enterprise (Top Tier Track)',
                'details' => "For global brands, celebrity-led lines, and enterprise vendors needing maximum exposure and\r\npartnership opportunities.",
                'status' => 1,
                'parent_id' => null,
                'created_at' => '2025-11-08 15:02:17',
                'updated_at' => '2025-11-08 15:02:17'
            ],
            [
                'id' => 15,
                'name' => 'Celebrity VIP',
                'details' => null,
                'status' => 1,
                'parent_id' => 14,
                'created_at' => '2025-11-08 15:02:28',
                'updated_at' => '2025-11-08 16:30:39'
            ],
            [
                'id' => 16,
                'name' => 'Celebrity All-Access',
                'details' => null,
                'status' => 1,
                'parent_id' => 14,
                'created_at' => '2025-11-08 15:02:42',
                'updated_at' => '2025-11-08 15:02:42'
            ],
            [
                'id' => 17,
                'name' => 'Celebrity Legacy',
                'details' => null,
                'status' => 1,
                'parent_id' => 14,
                'created_at' => '2025-11-08 15:02:55',
                'updated_at' => '2025-11-08 15:02:55'
            ],
            [
                'id' => 18,
                'name' => 'Free Starter',
                'details' => null,
                'status' => 1,
                'parent_id' => 1,
                'created_at' => '2025-11-08 15:04:00',
                'updated_at' => '2025-11-08 15:04:00'
            ],
        ], ['id']);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TrimSubscriptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder will:
     * - remove seller_package_payments with zero amount
     * - ensure only the specified kept subscription entries exist (create users/shops/payments if missing)
     */
    public function run()
    {
        // Remove zero-amount seller package payments
        DB::table('seller_package_payments')->where('amount', 0)->delete();

        $kept = [
            [
                'name' => 'Candice Valencia',
                'email' => 'jowiwexah@mailinator.com',
                'user_type' => 'service_provider',
                'package_name' => 'Indie Basic',
                'service_category' => 'Auto & Repair',
                'price' => 20.00,
                'duration' => 365,
                'commission_rate' => 10.00,
                'last_payment' => '2025-11-23',
            ],
            [
                'name' => 'Dominique Branch',
                'email' => 'serviceseller@gmail.com',
                'user_type' => 'service_provider',
                'package_name' => 'Indie Basic',
                'service_category' => 'Auto & Repair',
                'price' => 20.00,
                'duration' => 365,
                'commission_rate' => 10.00,
                'last_payment' => '2025-11-23',
            ],
            [
                'name' => 'Jillian Mcleod',
                'email' => 'zemefu@mailinator.com',
                'user_type' => 'seller',
                'package_name' => 'Indie Pro',
                'service_category' => null,
                'price' => 30.00,
                'duration' => 365,
                'commission_rate' => 8.00,
                'last_payment' => '2025-11-17',
            ],
            [
                'name' => 'Azalia Kennedy',
                'email' => 'qupogiqyci@mailinator.com',
                'user_type' => 'service_provider',
                'package_name' => 'Indie Basic',
                'service_category' => null,
                'price' => 20.00,
                'duration' => 365,
                'commission_rate' => 10.00,
                'last_payment' => '2025-11-12',
            ],
            [
                'name' => 'Kitra Goff',
                'email' => 'mipi@mailinator.com',
                'user_type' => 'service_provider',
                'package_name' => 'Indie Basic',
                'service_category' => null,
                'price' => 20.00,
                'duration' => 365,
                'commission_rate' => 10.00,
                'last_payment' => '2025-11-12',
            ],
            [
                'name' => 'Veda Lewis',
                'email' => 'sozupaxan@mailinator.com',
                'user_type' => 'service_provider',
                'package_name' => 'Indie Basic',
                'service_category' => null,
                'price' => 20.00,
                'duration' => 365,
                'commission_rate' => 10.00,
                'last_payment' => '2025-11-12',
            ],
        ];

        // Ensure packages exist (create minimal if missing). The seller_packages table
        // in this DB snapshot does not contain a 'name' column, so we find by price/duration/commission_rate.
        foreach (['Indie Basic' => 20.00, 'Indie Pro' => 30.00] as $pname => $pprice) {
            $expectedCommission = ($pname === 'Indie Pro') ? 8.00 : 10.00;
            $pkg = DB::table('seller_packages')
                ->where('price', $pprice)
                ->where('duration', 365)
                ->where('commission_rate', $expectedCommission)
                ->first();
            if (! $pkg) {
                DB::table('seller_packages')->insert([
                    'services' => $pname,
                    'price' => $pprice,
                    'commission_rate' => $expectedCommission,
                    'product_upload_limit' => 100,
                    'duration' => 365,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach ($kept as $k) {
            $user = DB::table('users')->where('email', $k['email'])->first();
            if (! $user) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $k['name'],
                    'email' => $k['email'],
                    'password' => bcrypt('password'),
                    'user_type' => $k['user_type'],
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $userId = $user->id;
                DB::table('users')->where('id', $userId)->update([
                    'name' => $k['name'],
                    'user_type' => $k['user_type'],
                    'updated_at' => now(),
                ]);
            }

            // Find package by price/duration/commission; if not found, create minimal package.
            $pkg = DB::table('seller_packages')
                ->where('price', $k['price'])
                ->where('duration', $k['duration'])
                ->where('commission_rate', $k['commission_rate'])
                ->first();
            if ($pkg) {
                $pkgId = $pkg->id;
            } else {
                $pkgId = DB::table('seller_packages')->insertGetId([
                    'services' => $k['package_name'],
                    'price' => $k['price'],
                    'commission_rate' => $k['commission_rate'],
                    'product_upload_limit' => 100,
                    'duration' => $k['duration'],
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Ensure shop
            $shop = DB::table('shops')->where('user_id', $userId)->first();
            if (! $shop) {
                $shopId = DB::table('shops')->insertGetId([
                    'user_id' => $userId,
                    'name' => $k['name'] . ' Shop',
                    'vendor_type' => ($k['user_type'] === 'service_provider') ? 'vendor_5' : 'vendor_1',
                    'seller_package_id' => $pkgId,
                    'service_category' => $k['service_category'],
                    'package_invalid_at' => Carbon::parse($k['last_payment'])->addDays($k['duration'])->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $shopId = $shop->id;
                DB::table('shops')->where('id', $shopId)->update([
                    'seller_package_id' => $pkgId,
                    'service_category' => $k['service_category'],
                    'package_invalid_at' => Carbon::parse($k['last_payment'])->addDays($k['duration'])->toDateString(),
                    'updated_at' => now(),
                ]);
            }

            // Create payment record for last payment if missing
            $existingPayment = DB::table('seller_package_payments')
                ->where('user_id', $userId)
                ->where('seller_package_id', $pkgId)
                ->whereDate('created_at', Carbon::parse($k['last_payment'])->toDateString())
                ->first();

            if (! $existingPayment) {
                DB::table('seller_package_payments')->insert([
                    'user_id' => $userId,
                    'seller_package_id' => $pkgId,
                    'amount' => $k['price'],
                    'payment_method' => 'seeded',
                    'payment_details' => json_encode(['seed' => true]),
                    'trx_id' => null,
                    'created_at' => Carbon::parse($k['last_payment'])->toDateTimeString(),
                    'updated_at' => Carbon::parse($k['last_payment'])->toDateTimeString(),
                ]);
            }
        }
    }
}



<?php
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$shopIds = [4,5,6,7,8,9,10,11,12,13,14,15,20,21,22];

$shops = DB::table('shops')->whereIn('id', $shopIds)->get();
$userIds = $shops->pluck('user_id')->filter()->unique()->values()->all();

echo "Deleting seller_package_payments for users: " . implode(',', $userIds) . "\n";
$delPayments = 0;
if (!empty($userIds)) {
    $delPayments = DB::table('seller_package_payments')->whereIn('user_id', $userIds)->delete();
}
echo "Deleted payments: $delPayments\n";

echo "Deleting shops with ids: " . implode(',', $shopIds) . "\n";
$delShops = DB::table('shops')->whereIn('id', $shopIds)->delete();
echo "Deleted shops: $delShops\n";

echo "Done.\n";



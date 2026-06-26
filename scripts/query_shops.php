<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
$ids = [4,5,6,7,8,9,10,11,12,13,14,15,20,21,22];
$rows = DB::table('shops')->whereIn('shops.id', $ids)
    ->leftJoin('users','shops.user_id','users.id')
    ->leftJoin('seller_packages','shops.seller_package_id','seller_packages.id')
    ->select('shops.id as shop_id','shops.user_id','users.name as user_name','users.email as user_email','shops.seller_package_id','seller_packages.services as package_name','shops.service_category','shops.package_invalid_at')
    ->orderBy('shops.id')
    ->get();
echo json_encode($rows);



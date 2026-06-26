<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
$rows = DB::table('seller_package_payments')
    ->select('user_id','seller_package_id','amount','created_at')
    ->orderByDesc('created_at')
    ->limit(20)
    ->get();
echo json_encode($rows);



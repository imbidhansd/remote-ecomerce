<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: notifications
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => '00a116ec-9306-4cbe-9b27-740038f489d5',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 23,
    'data' => '{"order_id":13,"order_code":"20250824-18263564","user_id":8,"seller_id":23,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:46',
    'updated_at' => '2025-08-24 12:26:46',
  ),
  1 => 
  array (
    'id' => '01969baa-7f82-4eff-a54b-16ff48a83e30',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 3,
    'data' => '{"order_id":19,"order_code":"20250825-11040336","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 05:04:05',
    'updated_at' => '2025-08-25 05:04:05',
  ),
  2 => 
  array (
    'id' => '01fe9f15-9495-4936-a680-4a3eb6cb68f8',
    'notification_type_id' => 6,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":10,"order_code":"20241124-14034915","user_id":26,"seller_id":9,"status":"confirmed"}',
    'read_at' => '2024-11-24 08:07:32',
    'created_at' => '2024-11-24 08:06:05',
    'updated_at' => '2024-11-24 08:07:32',
  ),
  3 => 
  array (
    'id' => '0ce4ed2d-20ae-4275-9d3d-33af2ea7674a',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":14,"order_code":"20250824-18314881","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:31:49',
    'updated_at' => '2025-08-24 12:31:49',
  ),
  4 => 
  array (
    'id' => '0da00682-e257-44eb-a601-6d7593cbef56',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 12,
    'data' => '{"order_id":11,"order_code":"20250824-18263536","user_id":8,"seller_id":12,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:45',
    'updated_at' => '2025-08-24 12:26:45',
  ),
  5 => 
  array (
    'id' => '1610e58d-087a-43f5-a70f-8f8859348133',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":16,"order_code":"20250825-10024563","user_id":8,"seller_id":9,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:02:47',
    'updated_at' => '2025-08-25 04:02:47',
  ),
  6 => 
  array (
    'id' => '1ab387dd-d70d-442b-baa8-2cf2bae89ad2',
    'notification_type_id' => 19,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":10,"order_code":"20241124-14034915","user_id":26,"seller_id":9,"status":"paid"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:05:57',
    'updated_at' => '2024-11-24 08:05:57',
  ),
  7 => 
  array (
    'id' => '1bf003ad-2500-4713-90ea-d8c00ed1a516',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":16,"order_code":"20250825-10024563","user_id":8,"seller_id":9,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:02:47',
    'updated_at' => '2025-08-25 04:02:47',
  ),
  8 => 
  array (
    'id' => '1f6fadfd-751d-40b2-b90c-2f9811800509',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":14,"order_code":"20250824-18314881","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:31:49',
    'updated_at' => '2025-08-24 12:31:49',
  ),
  9 => 
  array (
    'id' => '237c7139-7b89-44c6-8a84-ba49567a91bf',
    'notification_type_id' => 21,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":10,"order_code":"20241124-14034915","user_id":26,"seller_id":9,"status":"paid"}',
    'read_at' => '2024-11-24 08:07:32',
    'created_at' => '2024-11-24 08:05:57',
    'updated_at' => '2024-11-24 08:07:32',
  ),
  10 => 
  array (
    'id' => '2542ca2f-2e4f-49ca-bd3f-34fb22ac1cb3',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":12,"order_code":"20250824-18263525","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:45',
    'updated_at' => '2025-08-24 12:26:45',
  ),
  11 => 
  array (
    'id' => '2890507a-225e-49d5-b515-a89ddf04a4a3',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 3,
    'data' => '{"order_id":12,"order_code":"20250824-18263525","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:45',
    'updated_at' => '2025-08-24 12:26:45',
  ),
  12 => 
  array (
    'id' => '28e82b99-c95c-459d-8cfa-a86e631ef762',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":10,"order_code":"20241124-14034915","user_id":26,"seller_id":9,"status":"placed"}',
    'read_at' => '2024-11-24 08:04:18',
    'created_at' => '2024-11-24 08:03:50',
    'updated_at' => '2024-11-24 08:04:18',
  ),
  13 => 
  array (
    'id' => '2c1c3b04-c70d-4913-96b6-1e8b058c1661',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:59',
    'updated_at' => '2025-08-14 23:50:59',
  ),
  14 => 
  array (
    'id' => '2fbe54a5-4c81-41a2-9662-d86867c93f99',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":17,"order_code":"20250825-10051320","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:05:15',
    'updated_at' => '2025-08-25 04:05:15',
  ),
  15 => 
  array (
    'id' => '34b2b1c6-9677-4d17-a1a9-f93d65a7af9f',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 3,
    'data' => '{"name":"Demo Seller Shop","id":1,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-08-27 16:59:09',
    'updated_at' => '2024-08-27 16:59:09',
  ),
  16 => 
  array (
    'id' => '358cb1a6-00e6-45a2-9eda-756068c0bd94',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":10,"order_code":"20241124-14034915","user_id":26,"seller_id":9,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:03:50',
    'updated_at' => '2024-11-24 08:03:50',
  ),
  17 => 
  array (
    'id' => '387924bb-13b6-42b0-8963-3d19763a1299',
    'notification_type_id' => 28,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"rejected"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:57',
    'updated_at' => '2025-08-14 23:50:57',
  ),
  18 => 
  array (
    'id' => '3c624da7-0a25-4b03-a8c6-2da70da8faad',
    'notification_type_id' => 28,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"rejected"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:53',
    'updated_at' => '2025-08-14 23:50:53',
  ),
  19 => 
  array (
    'id' => '417e4a45-3e82-48b1-9a7d-35029abcf78a',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 07:56:20',
    'updated_at' => '2024-11-24 07:56:20',
  ),
  20 => 
  array (
    'id' => '45ea1d11-4c8b-4a38-9484-666516149b46',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":15,"order_code":"20250825-09315425","user_id":8,"seller_id":12,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 03:31:56',
    'updated_at' => '2025-08-25 03:31:56',
  ),
  21 => 
  array (
    'id' => '4aaacc91-97ff-4000-a8f7-aea901d5a8d3',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 3,
    'data' => '{"order_id":18,"order_code":"20250825-10120010","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:12:02',
    'updated_at' => '2025-08-25 04:12:02',
  ),
  22 => 
  array (
    'id' => '4f01dca5-7f5f-4f6c-8c1f-28cf12e81211',
    'notification_type_id' => 13,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"delivered"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:12:13',
    'updated_at' => '2024-11-24 08:12:13',
  ),
  23 => 
  array (
    'id' => '567c6b59-ab8a-4f92-9052-49c5d3e0601f',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 15,
    'data' => '{"name":"Brand Shop Test","id":6,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-09-10 19:43:57',
    'updated_at' => '2024-09-10 19:43:57',
  ),
  24 => 
  array (
    'id' => '60185c83-7fc2-4c3a-8eae-82f12dbb8377',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 11,
    'data' => '{"name":"123456789","id":2,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-09-03 09:04:35',
    'updated_at' => '2024-09-03 09:04:35',
  ),
  25 => 
  array (
    'id' => '64845797-7357-4c44-b9fa-b0db12d4a182',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 3,
    'data' => '{"order_id":14,"order_code":"20250824-18314881","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:31:49',
    'updated_at' => '2025-08-24 12:31:49',
  ),
  26 => 
  array (
    'id' => '64ec4bc3-0a20-42f2-834b-8f4699c40165',
    'notification_type_id' => 21,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"paid"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:12:21',
    'updated_at' => '2024-11-24 08:12:21',
  ),
  27 => 
  array (
    'id' => '666630c4-e8e5-45da-8afc-8f6c39dae0e2',
    'notification_type_id' => 19,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"paid"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:12:21',
    'updated_at' => '2024-11-24 08:12:21',
  ),
  28 => 
  array (
    'id' => '66c5599d-5c26-4631-8b98-97ed2215d7da',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":11,"order_code":"20250824-18263536","user_id":8,"seller_id":12,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:45',
    'updated_at' => '2025-08-24 12:26:45',
  ),
  29 => 
  array (
    'id' => '6af8bd66-75c1-4500-b1a8-87ffa1ad6953',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":17,"order_code":"20250825-10051320","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:05:15',
    'updated_at' => '2025-08-25 04:05:15',
  ),
  30 => 
  array (
    'id' => '6d88a875-8760-4c1d-ac8b-be6ec5f3ee47',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":13,"order_code":"20250824-18263564","user_id":8,"seller_id":23,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:46',
    'updated_at' => '2025-08-24 12:26:46',
  ),
  31 => 
  array (
    'id' => '715c4a64-0415-46aa-bbb9-d2a8a054b81c',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 13,
    'data' => '{"name":"Test Shop","id":4,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-09-08 17:18:36',
    'updated_at' => '2024-09-08 17:18:36',
  ),
  32 => 
  array (
    'id' => '7c339dad-3881-4bd2-b075-81616b1ebf60',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:53',
    'updated_at' => '2025-08-14 23:50:53',
  ),
  33 => 
  array (
    'id' => '7e175d7b-4d80-4fe8-ad40-f20e00114bea',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 12,
    'data' => '{"order_id":15,"order_code":"20250825-09315425","user_id":8,"seller_id":12,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 03:31:56',
    'updated_at' => '2025-08-25 03:31:56',
  ),
  34 => 
  array (
    'id' => '7e17a361-4f3a-412e-b38a-ec834067bffd',
    'notification_type_id' => 10,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"on_the_way"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:10:45',
    'updated_at' => '2024-11-24 08:10:45',
  ),
  35 => 
  array (
    'id' => '7fece7e2-a254-4d13-abcb-02f8368d53cd',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:57',
    'updated_at' => '2025-08-14 23:50:57',
  ),
  36 => 
  array (
    'id' => '8e94e210-b925-4b89-9064-faed1bca3bff',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":12,"order_code":"20250824-18263525","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:45',
    'updated_at' => '2025-08-24 12:26:45',
  ),
  37 => 
  array (
    'id' => '9435dcd9-a9b5-4392-9f04-67d7bea766f6',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 14,
    'data' => '{"name":"Jack Shop","id":5,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-09-10 19:30:13',
    'updated_at' => '2024-09-10 19:30:13',
  ),
  38 => 
  array (
    'id' => 'aa525191-5d2d-42b0-977f-f292a6099d66',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":11,"order_code":"20250824-18263536","user_id":8,"seller_id":12,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:45',
    'updated_at' => '2025-08-24 12:26:45',
  ),
  39 => 
  array (
    'id' => 'ab4ac343-9945-481e-b84a-45d4b9f566db',
    'notification_type_id' => 4,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":10,"order_code":"20241124-14034915","user_id":26,"seller_id":9,"status":"confirmed"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:06:05',
    'updated_at' => '2024-11-24 08:06:05',
  ),
  40 => 
  array (
    'id' => 'afd76db6-fe90-45c2-a2ab-134f32bd361a',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":18,"order_code":"20250825-10120010","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:12:02',
    'updated_at' => '2025-08-25 04:12:02',
  ),
  41 => 
  array (
    'id' => 'ba1a5be3-20fb-4056-823c-2277cde36a6e',
    'notification_type_id' => 12,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"on_the_way"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:10:45',
    'updated_at' => '2024-11-24 08:10:45',
  ),
  42 => 
  array (
    'id' => 'c29ad8f5-cd21-4d2f-864f-a9a4d2043809',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":19,"order_code":"20250825-11040336","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 05:04:05',
    'updated_at' => '2025-08-25 05:04:05',
  ),
  43 => 
  array (
    'id' => 'c6636687-67a1-44e2-bc52-79a6e3b3a7b9',
    'notification_type_id' => 2,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 3,
    'data' => '{"order_id":17,"order_code":"20250825-10051320","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:05:15',
    'updated_at' => '2025-08-25 04:05:15',
  ),
  44 => 
  array (
    'id' => 'cc41695a-5c6c-4503-ae12-015dace5c80a',
    'notification_type_id' => 28,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"rejected"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:59',
    'updated_at' => '2025-08-14 23:50:59',
  ),
  45 => 
  array (
    'id' => 'd013f6c4-152b-400c-b365-9f2e30b33d3f',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 24,
    'data' => '{"name":"Brand Shop","id":13,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-11-21 04:41:01',
    'updated_at' => '2024-11-21 04:41:01',
  ),
  46 => 
  array (
    'id' => 'd4bb9c94-81a5-403a-9c52-7f04081f5ca9',
    'notification_type_id' => 1,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"order_id":18,"order_code":"20250825-10120010","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 04:12:02',
    'updated_at' => '2025-08-25 04:12:02',
  ),
  47 => 
  array (
    'id' => 'e2c43918-9853-400e-9ede-fb9a0ef98e4a',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 23,
    'data' => '{"name":"influencer","id":12,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-11-20 11:04:04',
    'updated_at' => '2024-11-20 11:04:04',
  ),
  48 => 
  array (
    'id' => 'e556ffd0-d5cb-4654-a347-94eedc6bf456',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"placed"}',
    'read_at' => '2024-11-24 08:03:07',
    'created_at' => '2024-11-24 07:56:20',
    'updated_at' => '2024-11-24 08:03:07',
  ),
  49 => 
  array (
    'id' => 'ef10e5be-c5ca-4899-a099-9b646961fe70',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":13,"order_code":"20250824-18263564","user_id":8,"seller_id":23,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-24 12:26:46',
    'updated_at' => '2025-08-24 12:26:46',
  ),
  50 => 
  array (
    'id' => 'f3357dfd-00f3-4d63-9070-364d4b6e190d',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 25,
    'data' => '{"name":"Brand Shop Demo","id":14,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2024-11-23 17:56:33',
    'updated_at' => '2024-11-23 17:56:33',
  ),
  51 => 
  array (
    'id' => 'f4417e7a-341d-431e-adda-e40dc2860c53',
    'notification_type_id' => 27,
    'type' => 'App\\Notifications\\ShopVerificationNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 355,
    'data' => '{"name":"Super Store","id":331,"status":"approved"}',
    'read_at' => NULL,
    'created_at' => '2025-08-14 23:50:59',
    'updated_at' => '2025-08-14 23:50:59',
  ),
  52 => 
  array (
    'id' => 'f5b4d8cf-f816-4c37-ab54-109e409fc79f',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":15,"order_code":"20250825-09315425","user_id":8,"seller_id":12,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 03:31:56',
    'updated_at' => '2025-08-25 03:31:56',
  ),
  53 => 
  array (
    'id' => 'f73dc8f8-dcd9-4166-961f-e125f4ad6258',
    'notification_type_id' => 3,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"order_id":19,"order_code":"20250825-11040336","user_id":8,"seller_id":3,"status":"placed"}',
    'read_at' => NULL,
    'created_at' => '2025-08-25 05:04:05',
    'updated_at' => '2025-08-25 05:04:05',
  ),
  54 => 
  array (
    'id' => 'fab93104-59cf-4333-b657-f9ad946739ce',
    'notification_type_id' => 15,
    'type' => 'App\\Notifications\\OrderNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 26,
    'data' => '{"order_id":9,"order_code":"20241124-13561854","user_id":26,"seller_id":9,"status":"delivered"}',
    'read_at' => NULL,
    'created_at' => '2024-11-24 08:12:13',
    'updated_at' => '2024-11-24 08:12:13',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('notifications')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('notifications')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}
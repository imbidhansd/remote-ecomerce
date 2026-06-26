<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSettingsSeeder extends Seeder
{
    public function run()
    {
        
        
        // Data extracted from dump for table: business_settings
        
        
        
        $rows = array (
  0 => 
  array (
    'id' => 1,
    'type' => 'home_default_currency',
    'value' => 27,
    'lang' => NULL,
    'created_at' => '2018-10-16 01:35:52',
    'updated_at' => '2024-08-27 05:18:00',
  ),
  1 => 
  array (
    'id' => 2,
    'type' => 'system_default_currency',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-16 01:36:58',
    'updated_at' => '2024-12-07 18:10:29',
  ),
  2 => 
  array (
    'id' => 3,
    'type' => 'currency_format',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-17 03:01:59',
    'updated_at' => '2018-10-17 03:01:59',
  ),
  3 => 
  array (
    'id' => 4,
    'type' => 'symbol_format',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-17 03:01:59',
    'updated_at' => '2019-01-20 02:10:55',
  ),
  4 => 
  array (
    'id' => 5,
    'type' => 'no_of_decimals',
    'value' => 2,
    'lang' => NULL,
    'created_at' => '2018-10-17 03:01:59',
    'updated_at' => '2020-03-04 00:57:16',
  ),
  5 => 
  array (
    'id' => 6,
    'type' => 'product_activation',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-28 01:38:37',
    'updated_at' => '2019-02-04 01:11:41',
  ),
  6 => 
  array (
    'id' => 7,
    'type' => 'vendor_system_activation',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-28 07:44:16',
    'updated_at' => '2019-02-04 01:11:38',
  ),
  7 => 
  array (
    'id' => 8,
    'type' => 'show_vendors',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-28 07:44:47',
    'updated_at' => '2019-02-04 01:11:13',
  ),
  8 => 
  array (
    'id' => 11,
    'type' => 'cash_payment',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-10-28 07:46:05',
    'updated_at' => '2019-01-24 03:40:18',
  ),
  9 => 
  array (
    'id' => 12,
    'type' => 'payumoney_payment',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2018-10-28 07:46:27',
    'updated_at' => '2019-03-05 05:41:36',
  ),
  10 => 
  array (
    'id' => 13,
    'type' => 'best_selling',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2018-12-24 08:13:44',
    'updated_at' => '2019-02-14 05:29:13',
  ),
  11 => 
  array (
    'id' => 14,
    'type' => 'paypal_sandbox',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-01-16 12:44:18',
    'updated_at' => '2019-01-16 12:44:18',
  ),
  12 => 
  array (
    'id' => 15,
    'type' => 'sslcommerz_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2019-01-16 12:44:18',
    'updated_at' => '2019-03-14 00:07:26',
  ),
  13 => 
  array (
    'id' => 17,
    'type' => 'vendor_commission',
    'value' => 20,
    'lang' => NULL,
    'created_at' => '2019-01-31 06:18:04',
    'updated_at' => '2019-04-13 06:49:26',
  ),
  14 => 
  array (
    'id' => 18,
    'type' => 'verification_form',
    'value' => '[{"type":"text","label":"Your name"},{"type":"text","label":"Shop name"},{"type":"text","label":"Email"},{"type":"text","label":"License No"},{"type":"text","label":"Full Address"},{"type":"text","label":"Phone Number"},{"type":"file","label":"Tax Papers"}]',
    'lang' => NULL,
    'created_at' => '2019-02-03 11:36:58',
    'updated_at' => '2019-02-16 06:14:42',
  ),
  15 => 
  array (
    'id' => 19,
    'type' => 'google_analytics',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-02-06 12:22:35',
    'updated_at' => '2019-02-06 12:22:35',
  ),
  16 => 
  array (
    'id' => 20,
    'type' => 'facebook_login',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-02-07 12:51:59',
    'updated_at' => '2019-02-08 19:41:15',
  ),
  17 => 
  array (
    'id' => 21,
    'type' => 'google_login',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-02-07 12:52:10',
    'updated_at' => '2019-02-08 19:41:14',
  ),
  18 => 
  array (
    'id' => 22,
    'type' => 'twitter_login',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-02-07 12:52:20',
    'updated_at' => '2019-02-08 02:32:56',
  ),
  19 => 
  array (
    'id' => 23,
    'type' => 'payumoney_payment',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2019-03-05 11:38:17',
    'updated_at' => '2019-03-05 11:38:17',
  ),
  20 => 
  array (
    'id' => 24,
    'type' => 'payumoney_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2019-03-05 11:38:17',
    'updated_at' => '2019-03-05 05:39:18',
  ),
  21 => 
  array (
    'id' => 36,
    'type' => 'facebook_chat',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-04-15 11:45:04',
    'updated_at' => '2019-04-15 11:45:04',
  ),
  22 => 
  array (
    'id' => 37,
    'type' => 'email_verification',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-04-30 07:30:07',
    'updated_at' => '2019-04-30 07:30:07',
  ),
  23 => 
  array (
    'id' => 38,
    'type' => 'wallet_system',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-05-19 08:05:44',
    'updated_at' => '2019-05-19 02:11:57',
  ),
  24 => 
  array (
    'id' => 39,
    'type' => 'coupon_system',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2019-06-11 09:46:18',
    'updated_at' => '2025-08-24 11:28:33',
  ),
  25 => 
  array (
    'id' => 40,
    'type' => 'current_version',
    'value' => 9.1,
    'lang' => NULL,
    'created_at' => '2019-06-11 09:46:18',
    'updated_at' => '2019-06-11 09:46:18',
  ),
  26 => 
  array (
    'id' => 42,
    'type' => 'instamojo_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2019-07-06 09:58:43',
    'updated_at' => '2019-07-06 09:58:43',
  ),
  27 => 
  array (
    'id' => 45,
    'type' => 'pickup_point',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-10-17 11:50:39',
    'updated_at' => '2019-10-17 11:50:39',
  ),
  28 => 
  array (
    'id' => 46,
    'type' => 'maintenance_mode',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-10-17 11:51:04',
    'updated_at' => '2019-10-17 11:51:04',
  ),
  29 => 
  array (
    'id' => 48,
    'type' => 'voguepay_sandbox',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2019-10-17 11:51:38',
    'updated_at' => '2019-10-17 11:51:38',
  ),
  30 => 
  array (
    'id' => 50,
    'type' => 'category_wise_commission',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2020-01-21 07:22:47',
    'updated_at' => '2020-01-21 07:22:47',
  ),
  31 => 
  array (
    'id' => 51,
    'type' => 'conversation_system',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-01-21 07:23:21',
    'updated_at' => '2020-01-21 07:23:21',
  ),
  32 => 
  array (
    'id' => 52,
    'type' => 'guest_checkout_active',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-01-22 07:36:38',
    'updated_at' => '2020-01-22 07:36:38',
  ),
  33 => 
  array (
    'id' => 53,
    'type' => 'facebook_pixel',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2020-01-22 11:43:58',
    'updated_at' => '2020-01-22 11:43:58',
  ),
  34 => 
  array (
    'id' => 55,
    'type' => 'classified_product',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2020-05-13 13:01:05',
    'updated_at' => '2020-05-13 13:01:05',
  ),
  35 => 
  array (
    'id' => 56,
    'type' => 'pos_activation_for_seller',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-06-11 09:45:02',
    'updated_at' => '2020-06-11 09:45:02',
  ),
  36 => 
  array (
    'id' => 57,
    'type' => 'shipping_type',
    'value' => 'flat_rate',
    'lang' => NULL,
    'created_at' => '2020-07-01 13:49:56',
    'updated_at' => '2025-08-24 12:06:05',
  ),
  37 => 
  array (
    'id' => 58,
    'type' => 'flat_rate_shipping_cost',
    'value' => 100,
    'lang' => NULL,
    'created_at' => '2020-07-01 13:49:56',
    'updated_at' => '2025-08-24 11:31:35',
  ),
  38 => 
  array (
    'id' => 59,
    'type' => 'shipping_cost_admin',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2020-07-01 13:49:56',
    'updated_at' => '2020-07-01 13:49:56',
  ),
  39 => 
  array (
    'id' => 60,
    'type' => 'payhere_sandbox',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2020-07-30 18:23:53',
    'updated_at' => '2020-07-30 18:23:53',
  ),
  40 => 
  array (
    'id' => 62,
    'type' => 'google_recaptcha',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2020-08-17 07:13:37',
    'updated_at' => '2020-08-17 07:13:37',
  ),
  41 => 
  array (
    'id' => 64,
    'type' => 'header_logo',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 11:27:19',
  ),
  42 => 
  array (
    'id' => 65,
    'type' => 'show_language_switcher',
    'value' => 'on',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  43 => 
  array (
    'id' => 66,
    'type' => 'show_currency_switcher',
    'value' => 'on',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  44 => 
  array (
    'id' => 67,
    'type' => 'header_stikcy',
    'value' => 'on',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  45 => 
  array (
    'id' => 68,
    'type' => 'footer_logo',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 11:28:08',
  ),
  46 => 
  array (
    'id' => 69,
    'type' => 'about_us_description',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  47 => 
  array (
    'id' => 70,
    'type' => 'contact_address',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  48 => 
  array (
    'id' => 71,
    'type' => 'contact_phone',
    'value' => 'Chatbot Coming',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-09-09 01:06:51',
  ),
  49 => 
  array (
    'id' => 72,
    'type' => 'contact_email',
    'value' => 'sales@bumppa.com',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 03:46:13',
  ),
  50 => 
  array (
    'id' => 73,
    'type' => 'widget_one_labels',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  51 => 
  array (
    'id' => 74,
    'type' => 'widget_one_links',
    'value' => '["#",null,null,null,null]',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 04:10:03',
  ),
  52 => 
  array (
    'id' => 75,
    'type' => 'widget_one',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  53 => 
  array (
    'id' => 76,
    'type' => 'frontend_copyright_text',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  54 => 
  array (
    'id' => 77,
    'type' => 'show_social_links',
    'value' => 'on',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 04:02:05',
  ),
  55 => 
  array (
    'id' => 78,
    'type' => 'facebook_link',
    'value' => '#',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 04:01:03',
  ),
  56 => 
  array (
    'id' => 79,
    'type' => 'twitter_link',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  57 => 
  array (
    'id' => 80,
    'type' => 'instagram_link',
    'value' => '#',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 04:01:03',
  ),
  58 => 
  array (
    'id' => 81,
    'type' => 'youtube_link',
    'value' => '#',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 04:01:03',
  ),
  59 => 
  array (
    'id' => 82,
    'type' => 'linkedin_link',
    'value' => '#',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-08-19 04:01:03',
  ),
  60 => 
  array (
    'id' => 83,
    'type' => 'payment_method_images',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  61 => 
  array (
    'id' => 84,
    'type' => 'home_slider_images',
    'value' => '["3"]',
    'lang' => 'en',
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 11:45:48',
  ),
  62 => 
  array (
    'id' => 85,
    'type' => 'home_slider_links',
    'value' => '["https:\\/\\/demo.bumppa.com\\/product\\/test-product-five"]',
    'lang' => 'en',
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2025-09-09 01:21:00',
  ),
  63 => 
  array (
    'id' => 86,
    'type' => 'home_banner1_images',
    'value' => '["138","139","140","141"]',
    'lang' => 'en',
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-12-23 12:14:36',
  ),
  64 => 
  array (
    'id' => 87,
    'type' => 'home_banner1_links',
    'value' => '["\\/quote",null,null,null]',
    'lang' => 'en',
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-12-24 20:03:18',
  ),
  65 => 
  array (
    'id' => 88,
    'type' => 'home_banner2_images',
    'value' => '["142","144","143"]',
    'lang' => 'en',
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-12-23 12:16:10',
  ),
  66 => 
  array (
    'id' => 89,
    'type' => 'home_banner2_links',
    'value' => '["https:\\/\\/www.youtube.com",null,null]',
    'lang' => 'en',
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-12-24 19:15:48',
  ),
  67 => 
  array (
    'id' => 90,
    'type' => 'home_categories',
    'value' => '[]',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  68 => 
  array (
    'id' => 91,
    'type' => 'top10_categories',
    'value' => '[]',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  69 => 
  array (
    'id' => 92,
    'type' => 'top10_brands',
    'value' => '[]',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  70 => 
  array (
    'id' => 93,
    'type' => 'website_name',
    'value' => 'Bumppa Marketplace',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 05:24:38',
  ),
  71 => 
  array (
    'id' => 94,
    'type' => 'site_motto',
    'value' => 'Online Shopping Worldwide',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 05:24:38',
  ),
  72 => 
  array (
    'id' => 95,
    'type' => 'site_icon',
    'value' => 2,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 11:34:37',
  ),
  73 => 
  array (
    'id' => 96,
    'type' => 'base_color',
    'value' => '#e62e04',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  74 => 
  array (
    'id' => 97,
    'type' => 'base_hov_color',
    'value' => '#e62e04',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  75 => 
  array (
    'id' => 98,
    'type' => 'meta_title',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  76 => 
  array (
    'id' => 99,
    'type' => 'meta_description',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  77 => 
  array (
    'id' => 100,
    'type' => 'meta_keywords',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  78 => 
  array (
    'id' => 101,
    'type' => 'meta_image',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  79 => 
  array (
    'id' => 102,
    'type' => 'site_name',
    'value' => 'Bumppa Marketplace',
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 05:24:38',
  ),
  80 => 
  array (
    'id' => 103,
    'type' => 'system_logo_white',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 05:24:38',
  ),
  81 => 
  array (
    'id' => 104,
    'type' => 'system_logo_black',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2024-08-27 05:24:38',
  ),
  82 => 
  array (
    'id' => 105,
    'type' => 'timezone',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  83 => 
  array (
    'id' => 106,
    'type' => 'admin_login_background',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2020-11-16 07:26:36',
    'updated_at' => '2020-11-16 07:26:36',
  ),
  84 => 
  array (
    'id' => 107,
    'type' => 'iyzico_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-12-30 16:45:56',
    'updated_at' => '2020-12-30 16:45:56',
  ),
  85 => 
  array (
    'id' => 109,
    'type' => 'decimal_separator',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2020-12-30 16:45:56',
    'updated_at' => '2020-12-30 16:45:56',
  ),
  86 => 
  array (
    'id' => 112,
    'type' => 'bkash_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2021-01-22 10:30:03',
    'updated_at' => '2021-01-22 10:30:03',
  ),
  87 => 
  array (
    'id' => 113,
    'type' => 'header_menu_labels',
    'value' => '["influencer","Brand Shop","Celebrity","Indie","About","Landing","Services","Pricing"]',
    'lang' => NULL,
    'created_at' => '2021-02-16 02:43:11',
    'updated_at' => '2025-09-13 03:42:58',
  ),
  88 => 
  array (
    'id' => 114,
    'type' => 'header_menu_links',
    'value' => '["https:\\/\\/demo.bumppa.com\\/shop\\/influencer-Shop-12","https:\\/\\/demo.bumppa.com\\/shop\\/ICON-STORE-6","https:\\/\\/demo.bumppa.com\\/shop\\/Gabrielle-Union-3","https:\\/\\/demo.bumppa.com\\/shop\\/Super-Store-331","https:\\/\\/demo.bumppa.com\\/shop\\/Super-Store-331","https:\\/\\/demo.bumppa.com\\/aboutus","https:\\/\\/demo.bumppa.com\\/landing","https:\\/\\/demo.bumppa.com\\/newreg"]',
    'lang' => NULL,
    'created_at' => '2021-02-16 02:43:11',
    'updated_at' => '2025-09-09 00:34:26',
  ),
  89 => 
  array (
    'id' => 115,
    'type' => 'proxypay',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2021-06-20 11:25:42',
    'updated_at' => '2021-06-20 11:25:42',
  ),
  90 => 
  array (
    'id' => 116,
    'type' => 'proxypay_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2021-06-20 11:25:42',
    'updated_at' => '2021-06-20 11:25:42',
  ),
  91 => 
  array (
    'id' => 117,
    'type' => 'google_map',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2021-07-27 15:49:39',
    'updated_at' => '2021-07-27 15:49:39',
  ),
  92 => 
  array (
    'id' => 118,
    'type' => 'google_firebase',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2021-07-27 15:49:39',
    'updated_at' => '2021-07-27 15:49:39',
  ),
  93 => 
  array (
    'id' => 119,
    'type' => 'authorizenet_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2021-02-16 02:43:11',
    'updated_at' => '2021-06-14 05:00:23',
  ),
  94 => 
  array (
    'id' => 120,
    'type' => 'min_order_amount_check_activat',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2022-04-17 06:57:17',
    'updated_at' => '2022-04-17 06:57:17',
  ),
  95 => 
  array (
    'id' => 121,
    'type' => 'minimum_order_amount',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2022-04-17 06:57:17',
    'updated_at' => '2022-04-17 06:57:17',
  ),
  96 => 
  array (
    'id' => 122,
    'type' => 'item_name',
    'value' => 'eCommerce',
    'lang' => NULL,
    'created_at' => '2022-04-17 06:57:17',
    'updated_at' => '2022-04-17 06:57:17',
  ),
  97 => 
  array (
    'id' => 124,
    'type' => 'aamarpay_sandbox',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2022-04-17 06:57:17',
    'updated_at' => '2022-04-17 06:57:17',
  ),
  98 => 
  array (
    'id' => 125,
    'type' => 'secondary_base_color',
    'value' => '#f2972c',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2025-08-19 02:38:10',
  ),
  99 => 
  array (
    'id' => 126,
    'type' => 'secondary_base_hov_color',
    'value' => '#0f6f41',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  100 => 
  array (
    'id' => 127,
    'type' => 'header_nav_menu_text',
    'value' => 'light',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  101 => 
  array (
    'id' => 128,
    'type' => 'homepage_select',
    'value' => 'classic',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2025-08-15 12:08:27',
  ),
  102 => 
  array (
    'id' => 129,
    'type' => 'todays_deal_section_bg',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  103 => 
  array (
    'id' => 130,
    'type' => 'todays_deal_section_bg_color',
    'value' => '#3d4666',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  104 => 
  array (
    'id' => 131,
    'type' => 'flash_deal_bg_color',
    'value' => '#d33533',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  105 => 
  array (
    'id' => 132,
    'type' => 'flash_deal_bg_full_width',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  106 => 
  array (
    'id' => 133,
    'type' => 'flash_deal_banner_menu_text',
    'value' => 'light',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  107 => 
  array (
    'id' => 134,
    'type' => 'todays_deal_banner_text_color',
    'value' => 'light',
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  108 => 
  array (
    'id' => 135,
    'type' => 'coupon_background_image',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2023-11-19 09:45:29',
    'updated_at' => '2023-11-19 09:45:29',
  ),
  109 => 
  array (
    'id' => 136,
    'type' => 'admin_login_page_image',
    'value' => 178,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-08-14 23:46:14',
  ),
  110 => 
  array (
    'id' => 137,
    'type' => 'customer_login_page_image',
    'value' => 213,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-09-11 05:13:29',
  ),
  111 => 
  array (
    'id' => 138,
    'type' => 'customer_register_page_image',
    'value' => 211,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-09-11 05:13:29',
  ),
  112 => 
  array (
    'id' => 139,
    'type' => 'seller_login_page_image',
    'value' => 212,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-09-11 05:13:29',
  ),
  113 => 
  array (
    'id' => 140,
    'type' => 'seller_register_page_image',
    'value' => 215,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-09-11 05:17:07',
  ),
  114 => 
  array (
    'id' => 141,
    'type' => 'delivery_boy_login_page_image',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  115 => 
  array (
    'id' => 142,
    'type' => 'forgot_password_page_image',
    'value' => 179,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-08-14 23:46:14',
  ),
  116 => 
  array (
    'id' => 143,
    'type' => 'password_reset_page_image',
    'value' => 179,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-08-14 23:46:14',
  ),
  117 => 
  array (
    'id' => 144,
    'type' => 'phone_number_verify_page_image',
    'value' => 178,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2025-08-14 23:46:14',
  ),
  118 => 
  array (
    'id' => 145,
    'type' => 'authentication_layout_select',
    'value' => 'boxed',
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  119 => 
  array (
    'id' => 146,
    'type' => 'flash_deal_card_bg_image',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  120 => 
  array (
    'id' => 147,
    'type' => 'flash_deal_card_bg_title',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  121 => 
  array (
    'id' => 148,
    'type' => 'flash_deal_card_bg_subtitle',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  122 => 
  array (
    'id' => 149,
    'type' => 'flash_deal_card_text',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  123 => 
  array (
    'id' => 150,
    'type' => 'todays_deal_card_bg_image',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  124 => 
  array (
    'id' => 151,
    'type' => 'todays_deal_card_bg_title',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  125 => 
  array (
    'id' => 152,
    'type' => 'todays_deal_card_bg_subtitle',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  126 => 
  array (
    'id' => 153,
    'type' => 'todays_deal_card_text',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  127 => 
  array (
    'id' => 154,
    'type' => 'new_product_card_bg_image',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  128 => 
  array (
    'id' => 155,
    'type' => 'new_product_card_bg_title',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  129 => 
  array (
    'id' => 156,
    'type' => 'new_product_card_bg_subtitle',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  130 => 
  array (
    'id' => 157,
    'type' => 'new_product_card_text',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  131 => 
  array (
    'id' => 158,
    'type' => 'featured_categories_text',
    'value' => 'dark',
    'lang' => NULL,
    'created_at' => '2023-12-11 09:55:33',
    'updated_at' => '2023-12-11 09:55:33',
  ),
  132 => 
  array (
    'id' => 159,
    'type' => 'guest_checkout_activation',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2024-03-05 12:35:24',
    'updated_at' => '2025-08-24 11:28:48',
  ),
  133 => 
  array (
    'id' => 160,
    'type' => 'slider_section_full_width',
    'value' => 0,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  134 => 
  array (
    'id' => 161,
    'type' => 'slider_section_bg_color',
    'value' => '#dedede',
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  135 => 
  array (
    'id' => 162,
    'type' => 'home_banner4_images',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  136 => 
  array (
    'id' => 163,
    'type' => 'home_banner4_links',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  137 => 
  array (
    'id' => 164,
    'type' => 'home_banner5_images',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  138 => 
  array (
    'id' => 165,
    'type' => 'home_banner5_links',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  139 => 
  array (
    'id' => 166,
    'type' => 'home_banner6_images',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  140 => 
  array (
    'id' => 167,
    'type' => 'home_banner6_links',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-03-19 06:12:16',
    'updated_at' => '2024-03-19 06:12:16',
  ),
  141 => 
  array (
    'id' => 168,
    'type' => 'last_viewed_product_activation',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2024-04-02 06:59:06',
    'updated_at' => '2024-04-02 06:59:06',
  ),
  142 => 
  array (
    'id' => 169,
    'type' => 'custom_alert_location',
    'value' => 'bottom-left',
    'lang' => NULL,
    'created_at' => '2024-04-03 03:30:20',
    'updated_at' => '2024-04-03 03:30:20',
  ),
  143 => 
  array (
    'id' => 170,
    'type' => 'notification_show_type',
    'value' => 'only_text',
    'lang' => NULL,
    'created_at' => '2024-06-11 07:25:53',
    'updated_at' => '2024-06-11 07:25:53',
  ),
  144 => 
  array (
    'id' => 171,
    'type' => 'cupon_text_color',
    'value' => 'dark',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  145 => 
  array (
    'id' => 172,
    'type' => 'flash_deal_section_outline',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  146 => 
  array (
    'id' => 173,
    'type' => 'flash_deal_section_outline_color',
    'value' => '#000000',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  147 => 
  array (
    'id' => 174,
    'type' => 'featured_section_bg_color',
    'value' => '#ffffff',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  148 => 
  array (
    'id' => 175,
    'type' => 'featured_section_outline',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  149 => 
  array (
    'id' => 176,
    'type' => 'featured_section_outline_color',
    'value' => '#dfdfe6',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  150 => 
  array (
    'id' => 177,
    'type' => 'best_selling_section_bg_color',
    'value' => '#ffffff',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  151 => 
  array (
    'id' => 178,
    'type' => 'best_selling_section_outline',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  152 => 
  array (
    'id' => 179,
    'type' => 'best_selling_section_outline_color',
    'value' => '#dfdfe6',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  153 => 
  array (
    'id' => 180,
    'type' => 'new_products_section_bg_color',
    'value' => '#f5f5f5',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  154 => 
  array (
    'id' => 181,
    'type' => 'new_products_section_outline',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  155 => 
  array (
    'id' => 182,
    'type' => 'new_products_section_outline_color',
    'value' => '#000000',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  156 => 
  array (
    'id' => 183,
    'type' => 'home_categories_section_bg_color',
    'value' => '#f2f4f5',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  157 => 
  array (
    'id' => 184,
    'type' => 'home_categories_content_bg_color',
    'value' => '#ffffff',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  158 => 
  array (
    'id' => 185,
    'type' => 'home_categories_content_outline',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  159 => 
  array (
    'id' => 186,
    'type' => 'home_categories_content_outline_color',
    'value' => '#000000',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  160 => 
  array (
    'id' => 187,
    'type' => 'classified_section_bg_color',
    'value' => '#fff9ed',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  161 => 
  array (
    'id' => 188,
    'type' => 'classified_section_outline',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  162 => 
  array (
    'id' => 189,
    'type' => 'classified_section_outline_color',
    'value' => '#000000',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  163 => 
  array (
    'id' => 190,
    'type' => 'sellers_section_bg_color',
    'value' => '#fff9ed',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  164 => 
  array (
    'id' => 191,
    'type' => 'sellers_section_outline',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  165 => 
  array (
    'id' => 192,
    'type' => 'sellers_section_outline_color',
    'value' => '#000000',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  166 => 
  array (
    'id' => 193,
    'type' => 'brands_section_bg_color',
    'value' => '#f0f2f5',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  167 => 
  array (
    'id' => 194,
    'type' => 'brands_section_outline',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  168 => 
  array (
    'id' => 195,
    'type' => 'brands_section_outline_color',
    'value' => '#000000',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  169 => 
  array (
    'id' => 196,
    'type' => 'uploaded_image_format',
    'value' => 'default',
    'lang' => NULL,
    'created_at' => '2024-07-14 06:16:47',
    'updated_at' => '2024-07-14 06:16:47',
  ),
  170 => 
  array (
    'id' => 197,
    'type' => 'purchase_code',
    'value' => 'bumppa9',
    'lang' => NULL,
    'created_at' => '2024-08-27 05:18:00',
    'updated_at' => '2024-08-27 05:18:00',
  ),
  171 => 
  array (
    'id' => 198,
    'type' => 'mpesa',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:19:24',
    'updated_at' => '2024-08-27 11:19:24',
  ),
  172 => 
  array (
    'id' => 199,
    'type' => 'flutterwave',
    'value' => 0,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:19:24',
    'updated_at' => '2024-08-27 11:19:24',
  ),
  173 => 
  array (
    'id' => 200,
    'type' => 'payfast_sandbox',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:19:24',
    'updated_at' => '2024-08-27 11:19:24',
  ),
  174 => 
  array (
    'id' => 201,
    'type' => 'payfast',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:19:24',
    'updated_at' => '2024-08-27 11:19:24',
  ),
  175 => 
  array (
    'id' => 202,
    'type' => 'club_point_convert_rate',
    'value' => 10,
    'lang' => NULL,
    'created_at' => '2019-03-12 05:58:23',
    'updated_at' => '2019-03-12 05:58:23',
  ),
  176 => 
  array (
    'id' => 203,
    'type' => 'refund_request_time',
    'value' => 3,
    'lang' => NULL,
    'created_at' => '2019-03-11 23:58:23',
    'updated_at' => '2019-03-11 23:58:23',
  ),
  177 => 
  array (
    'id' => 204,
    'type' => 'topbar_banner',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:27:19',
    'updated_at' => '2024-08-27 11:27:19',
  ),
  178 => 
  array (
    'id' => 205,
    'type' => 'topbar_banner_medium',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:27:19',
    'updated_at' => '2024-08-27 11:27:19',
  ),
  179 => 
  array (
    'id' => 206,
    'type' => 'topbar_banner_small',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:27:19',
    'updated_at' => '2024-08-27 11:27:19',
  ),
  180 => 
  array (
    'id' => 207,
    'type' => 'topbar_banner_link',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:27:19',
    'updated_at' => '2024-08-27 11:27:19',
  ),
  181 => 
  array (
    'id' => 208,
    'type' => 'helpline_number',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2024-08-27 11:27:19',
    'updated_at' => '2024-08-27 11:27:19',
  ),
  182 => 
  array (
    'id' => 209,
    'type' => 'about_us_description',
    'value' => '<font color="#1b1b28"><span style="font-size: 13px;">Problems trying to resolve the conflict between the two major realms of Classical physics: Newtonian mechanics.Problems trying to resolve</span></font>',
    'lang' => 'en',
    'created_at' => '2024-08-27 11:28:08',
    'updated_at' => '2025-08-19 04:05:27',
  ),
  183 => 
  array (
    'id' => 210,
    'type' => 'play_store_link',
    'value' => '#',
    'lang' => NULL,
    'created_at' => '2024-08-27 11:28:08',
    'updated_at' => '2024-08-27 11:28:08',
  ),
  184 => 
  array (
    'id' => 211,
    'type' => 'app_store_link',
    'value' => '#',
    'lang' => NULL,
    'created_at' => '2024-08-27 11:28:08',
    'updated_at' => '2024-08-27 11:28:08',
  ),
  185 => 
  array (
    'id' => 212,
    'type' => 'top_brands',
    'value' => '["1","2","3","4","5","6"]',
    'lang' => NULL,
    'created_at' => '2024-08-27 11:53:16',
    'updated_at' => '2024-08-27 11:53:16',
  ),
  186 => 
  array (
    'id' => 213,
    'type' => 'todays_deal_banner',
    'value' => 200,
    'lang' => 'en',
    'created_at' => '2024-08-27 11:56:17',
    'updated_at' => '2025-08-15 06:13:12',
  ),
  187 => 
  array (
    'id' => 214,
    'type' => 'todays_deal_banner_small',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-08-27 11:56:17',
    'updated_at' => '2024-08-27 11:56:17',
  ),
  188 => 
  array (
    'id' => 215,
    'type' => 'todays_deal_bg_color',
    'value' => 'FEATURED PRODUCTS',
    'lang' => NULL,
    'created_at' => '2024-08-27 11:56:17',
    'updated_at' => '2024-12-24 06:29:46',
  ),
  189 => 
  array (
    'id' => 216,
    'type' => 'banner_first_title',
    'value' => 'ABOUT COMPANY',
    'lang' => NULL,
    'created_at' => '2024-12-19 06:57:19',
    'updated_at' => '2024-12-24 20:02:32',
  ),
  190 => 
  array (
    'id' => 217,
    'type' => 'banner_second_title',
    'value' => 'ABOUT',
    'lang' => NULL,
    'created_at' => '2024-12-19 06:57:19',
    'updated_at' => '2024-12-24 20:02:32',
  ),
  191 => 
  array (
    'id' => 218,
    'type' => 'banner_description',
    'value' => 'We know how large objects will act,<br>but things on a small scale  Get Quote Now',
    'lang' => NULL,
    'created_at' => '2024-12-19 06:57:19',
    'updated_at' => '2024-12-19 06:57:19',
  ),
  192 => 
  array (
    'id' => 219,
    'type' => 'quote_link',
    'value' => '/quote',
    'lang' => NULL,
    'created_at' => '2024-12-19 06:57:19',
    'updated_at' => '2024-12-19 07:02:14',
  ),
  193 => 
  array (
    'id' => 220,
    'type' => 'about_banner',
    'value' => 119,
    'lang' => NULL,
    'created_at' => '2024-12-19 06:57:19',
    'updated_at' => '2024-12-24 20:04:30',
  ),
  194 => 
  array (
    'id' => 221,
    'type' => 'section_2_title_1',
    'value' => 'Problems trying',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  195 => 
  array (
    'id' => 222,
    'type' => 'section_2_description_1',
    'value' => 'Met minim Mollie non desert Alamo est sit cliquey dolor do met sent.',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  196 => 
  array (
    'id' => 223,
    'type' => 'section_2_title_2',
    'value' => 'Problems trying',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  197 => 
  array (
    'id' => 224,
    'type' => 'happy_customer_title',
    'value' => 'Happy Customers',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  198 => 
  array (
    'id' => 225,
    'type' => 'happy_customer_value',
    'value' => '15K',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  199 => 
  array (
    'id' => 226,
    'type' => 'monthly_visitors_title',
    'value' => 'Monthly Visitors',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  200 => 
  array (
    'id' => 227,
    'type' => 'monthly_visitors_value',
    'value' => '150K',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  201 => 
  array (
    'id' => 228,
    'type' => 'country_worlwide_title',
    'value' => 'Countries Worldwide',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  202 => 
  array (
    'id' => 229,
    'type' => 'country_worlwide_value',
    'value' => 15,
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  203 => 
  array (
    'id' => 230,
    'type' => 'top_partners_title',
    'value' => 'Top Partners',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  204 => 
  array (
    'id' => 231,
    'type' => 'top_partners_value',
    'value' => '100+',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:43:50',
    'updated_at' => '2024-12-19 07:43:50',
  ),
  205 => 
  array (
    'id' => 232,
    'type' => 'team_image',
    'value' => '["121","122","120"]',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:58:16',
    'updated_at' => '2024-12-19 07:58:16',
  ),
  206 => 
  array (
    'id' => 233,
    'type' => 'team_name',
    'value' => '["Bumppa","Bumppa","Bumppa"]',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:58:16',
    'updated_at' => '2024-12-19 07:58:16',
  ),
  207 => 
  array (
    'id' => 234,
    'type' => 'team_designation',
    'value' => '["Marketplace","Marketplace","Marketplace"]',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:58:16',
    'updated_at' => '2024-12-19 07:58:16',
  ),
  208 => 
  array (
    'id' => 235,
    'type' => 'team_facebook',
    'value' => '[null,null,null]',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:58:16',
    'updated_at' => '2024-12-19 07:58:16',
  ),
  209 => 
  array (
    'id' => 236,
    'type' => 'team_twitter',
    'value' => '[null,null,null]',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:58:16',
    'updated_at' => '2024-12-19 07:58:16',
  ),
  210 => 
  array (
    'id' => 237,
    'type' => 'team_youtube',
    'value' => '[null,null,null]',
    'lang' => NULL,
    'created_at' => '2024-12-19 07:58:16',
    'updated_at' => '2024-12-19 07:58:16',
  ),
  211 => 
  array (
    'id' => 238,
    'type' => 'team_title',
    'value' => 'Meet Our Team',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:10:34',
    'updated_at' => '2024-12-19 08:10:34',
  ),
  212 => 
  array (
    'id' => 239,
    'type' => 'team_description',
    'value' => 'Problems trying to resolve the conflict between <br> the two major realms of Classical physics: Newtonian mechanics',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:10:34',
    'updated_at' => '2024-12-19 08:10:34',
  ),
  213 => 
  array (
    'id' => 240,
    'type' => 'team_image',
    'value' => '["121","122","120"]',
    'lang' => 'en',
    'created_at' => '2024-12-19 08:10:34',
    'updated_at' => '2024-12-19 08:10:34',
  ),
  214 => 
  array (
    'id' => 241,
    'type' => 'faq_title',
    'value' => 'FAQ\'S',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:16:01',
    'updated_at' => '2024-12-19 08:16:01',
  ),
  215 => 
  array (
    'id' => 242,
    'type' => 'faq_description',
    'value' => 'Problems trying to resolve the conflict between <br> the two major realms of Classical physics: Newtonian mechanics',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:16:01',
    'updated_at' => '2024-12-19 08:16:01',
  ),
  216 => 
  array (
    'id' => 243,
    'type' => 'faq_questions',
    'value' => '["the quick fox jumps over the lazy dog","the quick fox jumps over the lazy dog","the quick fox jumps over the lazy dog","the quick fox jumps over the lazy dog","the quick fox jumps over the lazy dog","the quick fox jumps over the lazy dog"]',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:16:01',
    'updated_at' => '2024-12-19 08:16:01',
  ),
  217 => 
  array (
    'id' => 244,
    'type' => 'faq_asnwer',
    'value' => '["Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.","Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.","Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.","Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.","Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.","Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet."]',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:16:01',
    'updated_at' => '2024-12-19 08:16:01',
  ),
  218 => 
  array (
    'id' => 245,
    'type' => 'landing_first_title',
    'value' => 'ABOUT COMPANY',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:32:24',
    'updated_at' => '2024-12-19 08:32:24',
  ),
  219 => 
  array (
    'id' => 246,
    'type' => 'landing_second_title',
    'value' => 'Reach Millions of <br> B2B Buyers <br> Globally',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:32:24',
    'updated_at' => '2024-12-19 08:32:24',
  ),
  220 => 
  array (
    'id' => 247,
    'type' => 'sell_now_link',
    'value' => '/shops/create',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:32:24',
    'updated_at' => '2024-12-19 08:33:58',
  ),
  221 => 
  array (
    'id' => 248,
    'type' => 'landing_banner',
    'value' => 123,
    'lang' => NULL,
    'created_at' => '2024-12-19 08:32:24',
    'updated_at' => '2024-12-19 08:32:24',
  ),
  222 => 
  array (
    'id' => 249,
    'type' => 'landing_2nd_first_title',
    'value' => 'Your Marketplace',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:37:59',
    'updated_at' => '2024-12-19 08:37:59',
  ),
  223 => 
  array (
    'id' => 250,
    'type' => 'landing_2nd_second_title',
    'value' => 'A Tech Business <br> Behind Your Dreams',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:37:59',
    'updated_at' => '2024-12-19 08:37:59',
  ),
  224 => 
  array (
    'id' => 251,
    'type' => 'sell_2nd_now_link',
    'value' => '/shops/create',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:37:59',
    'updated_at' => '2024-12-19 08:37:59',
  ),
  225 => 
  array (
    'id' => 252,
    'type' => 'landing_2nd_banner',
    'value' => 124,
    'lang' => NULL,
    'created_at' => '2024-12-19 08:37:59',
    'updated_at' => '2024-12-19 08:37:59',
  ),
  226 => 
  array (
    'id' => 253,
    'type' => 'landing_counting_serial1',
    'value' => 1.0,
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:49',
  ),
  227 => 
  array (
    'id' => 254,
    'type' => 'landing_counting_title1',
    'value' => 'Easy to use',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  228 => 
  array (
    'id' => 255,
    'type' => 'landing_counting_description1',
    'value' => 'Things on a very <br> small that you have any direct',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  229 => 
  array (
    'id' => 256,
    'type' => 'landing_counting_serial2',
    'value' => 2.0,
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:49',
  ),
  230 => 
  array (
    'id' => 257,
    'type' => 'landing_counting_title2',
    'value' => 'Easy to use',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  231 => 
  array (
    'id' => 258,
    'type' => 'landing_counting_description2',
    'value' => 'Things on a very <br> small that you have any direct',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  232 => 
  array (
    'id' => 259,
    'type' => 'landing_counting_serial3',
    'value' => 3.0,
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:49',
  ),
  233 => 
  array (
    'id' => 260,
    'type' => 'landing_counting_title3',
    'value' => 'Easy to use',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  234 => 
  array (
    'id' => 261,
    'type' => 'landing_counting_description3',
    'value' => 'Things on a very <br> small that you have any direct',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  235 => 
  array (
    'id' => 262,
    'type' => 'landing_counting_serial4',
    'value' => 4.0,
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:49',
  ),
  236 => 
  array (
    'id' => 263,
    'type' => 'landing_counting_title4',
    'value' => 'Easy to use',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  237 => 
  array (
    'id' => 264,
    'type' => 'landing_counting_description4',
    'value' => 'Things on a very <br> small that you have any direct',
    'lang' => NULL,
    'created_at' => '2024-12-19 08:48:12',
    'updated_at' => '2024-12-19 08:48:12',
  ),
  238 => 
  array (
    'id' => 265,
    'type' => 'landing_counting_later_title1',
    'value' => 'So it really behaves like neither.',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  239 => 
  array (
    'id' => 266,
    'type' => 'landing_counting_later_description1',
    'value' => 'So it really <br> behaves like <br> neither.',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  240 => 
  array (
    'id' => 267,
    'type' => 'landing_counting_later_serial1',
    'value' => 'https://demo.activeitzone.com/ecommerce/blog/effective-self-defense-tips-for-women',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  241 => 
  array (
    'id' => 268,
    'type' => 'landing_counting_later_title2',
    'value' => 'What’s Covered',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  242 => 
  array (
    'id' => 269,
    'type' => 'landing_counting_later_description2',
    'value' => 'They do not behave like waves, they do not <br> behave like particles, they do not behave <br>             like clouds, or billiard balls, or weights on <br> springs, or like anything that you have ever seen.',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  243 => 
  array (
    'id' => 270,
    'type' => 'landing_counting_later_serial3',
    'value' => 'https://demo.activeitzone.com/ecommerce/blog/effective-self-defense-tips-for-women',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  244 => 
  array (
    'id' => 271,
    'type' => 'landing_counting_later_title3',
    'value' => 'What’s Covered',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  245 => 
  array (
    'id' => 272,
    'type' => 'landing_counting_later_description3',
    'value' => 'They do not behave like waves, they do not <br> behave like particles, they do not behave <br>             like clouds, or billiard balls, or weights on <br> springs, or like anything that you have ever seen.',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  246 => 
  array (
    'id' => 273,
    'type' => 'landing_counting_later_description4',
    'value' => '<p>Problems trying to resolve the conflict between the two major realms of Classical physics: Newtonian mechanics.</p>         <p>Problems trying to resolve the conflict between the two major realms of Classical physics: Newtonian mechanics </p>',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  247 => 
  array (
    'id' => 274,
    'type' => 'landing_counting_later_title4',
    'value' => 'We love what we do',
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  248 => 
  array (
    'id' => 275,
    'type' => 'landing_page_banner2',
    'value' => 125,
    'lang' => NULL,
    'created_at' => '2024-12-19 09:08:15',
    'updated_at' => '2024-12-19 09:08:15',
  ),
  249 => 
  array (
    'id' => 276,
    'type' => 'landing_counting_later_shorttitle',
    'value' => 'What’s Covered',
    'lang' => NULL,
    'created_at' => '2024-12-19 11:23:17',
    'updated_at' => '2024-12-19 11:23:17',
  ),
  250 => 
  array (
    'id' => 277,
    'type' => 'feature_title',
    'value' => 'Our Features',
    'lang' => NULL,
    'created_at' => '2024-12-19 12:16:49',
    'updated_at' => '2024-12-19 12:16:49',
  ),
  251 => 
  array (
    'id' => 278,
    'type' => 'feature_description',
    'value' => 'Did you find the question as you expected?',
    'lang' => NULL,
    'created_at' => '2024-12-19 12:16:49',
    'updated_at' => '2024-12-19 12:16:49',
  ),
  252 => 
  array (
    'id' => 279,
    'type' => 'feature_questions',
    'value' => '["How many steps to get start a Business?","How many steps to get start a Business?","How many steps to get start a Business?","How many steps to get start a Business?"]',
    'lang' => NULL,
    'created_at' => '2024-12-19 12:16:49',
    'updated_at' => '2024-12-19 12:16:49',
  ),
  253 => 
  array (
    'id' => 280,
    'type' => 'feature_asnwer',
    'value' => '["Et lectus viverra aenean malesuada praesent. Egestas praesent quam auctor amet ac, ac vel. Euismod proin massa feugiat gravida tellus auctor ac, vitae justo.","Et lectus viverra aenean malesuada praesent. Egestas praesent quam auctor amet ac, ac vel. Euismod proin massa feugiat gravida tellus auctor ac, vitae justo.","Et lectus viverra aenean malesuada praesent. Egestas praesent quam auctor amet ac, ac vel. Euismod proin massa feugiat gravida tellus auctor ac, vitae justo.","Et lectus viverra aenean malesuada praesent. Egestas praesent quam auctor amet ac, ac vel. Euismod proin massa feugiat gravida tellus auctor ac, vitae justo."]',
    'lang' => NULL,
    'created_at' => '2024-12-19 12:16:49',
    'updated_at' => '2024-12-19 12:16:49',
  ),
  254 => 
  array (
    'id' => 281,
    'type' => 'service_first_title',
    'value' => 'BUSINESS SERVICES',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:06:46',
    'updated_at' => '2024-12-21 05:06:46',
  ),
  255 => 
  array (
    'id' => 282,
    'type' => 'service_second_title',
    'value' => 'Discover new and trending products',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:06:46',
    'updated_at' => '2024-12-21 05:06:46',
  ),
  256 => 
  array (
    'id' => 283,
    'type' => 'service_banner',
    'value' => 126,
    'lang' => NULL,
    'created_at' => '2024-12-21 05:06:46',
    'updated_at' => '2024-12-21 05:06:46',
  ),
  257 => 
  array (
    'id' => 284,
    'type' => 'service_category_title',
    'value' => 'Source By Category',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:11:11',
    'updated_at' => '2024-12-21 05:11:22',
  ),
  258 => 
  array (
    'id' => 285,
    'type' => 'service_categoryimage',
    'value' => '["128","127"]',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:11:11',
    'updated_at' => '2024-12-21 05:11:11',
  ),
  259 => 
  array (
    'id' => 286,
    'type' => 'service_categoryname',
    'value' => '["Logistics Services","Certification, Inspection & Credit Management"]',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:11:11',
    'updated_at' => '2024-12-21 05:11:11',
  ),
  260 => 
  array (
    'id' => 287,
    'type' => 'service_categoryimage',
    'value' => '["128","127"]',
    'lang' => 'en',
    'created_at' => '2024-12-21 05:11:22',
    'updated_at' => '2024-12-21 05:11:22',
  ),
  261 => 
  array (
    'id' => 288,
    'type' => 'service_services_iamge',
    'value' => '["129","129","129","129","121"]',
    'lang' => 'en',
    'created_at' => '2024-12-21 05:22:44',
    'updated_at' => '2024-12-21 06:22:37',
  ),
  262 => 
  array (
    'id' => 289,
    'type' => 'service_services_title',
    'value' => '["Dhl Cargo Air Freight Rates Logistics Company","Dhl Cargo Air Freight Rates Logistics Company","Dhl Cargo Air Freight Rates Logistics Company","Dhl Cargo Air Freight Rates Logistics Company","BSB"]',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:22:44',
    'updated_at' => '2024-12-21 06:22:37',
  ),
  263 => 
  array (
    'id' => 290,
    'type' => 'service_service_price',
    'value' => '["$0.30","$0.40","$0.50","$0.60","$60"]',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:22:44',
    'updated_at' => '2024-12-21 06:22:37',
  ),
  264 => 
  array (
    'id' => 291,
    'type' => 'service_service_description',
    'value' => '["1 kilogram (MOQ)","1 kilogram (MOQ)","1 kilogram (MOQ)","1 kilogram (MOQ)","1 kilogram (MOQ)"]',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:22:44',
    'updated_at' => '2024-12-21 06:22:37',
  ),
  265 => 
  array (
    'id' => 292,
    'type' => 'service_service_category',
    'value' => '["Logistics Services","Certification, Inspection & Credit Management","Certification, Inspection & Credit Management","Logistics Services","Logistics Services"]',
    'lang' => NULL,
    'created_at' => '2024-12-21 05:24:14',
    'updated_at' => '2024-12-21 06:22:37',
  ),
  266 => 
  array (
    'id' => 293,
    'type' => 'three_section_image_1',
    'value' => 207,
    'lang' => 'en',
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-09-09 01:12:11',
  ),
  267 => 
  array (
    'id' => 294,
    'type' => 'three_section_image_2',
    'value' => 206,
    'lang' => 'en',
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-09-09 01:12:11',
  ),
  268 => 
  array (
    'id' => 295,
    'type' => 'three_section_image_3',
    'value' => 208,
    'lang' => 'en',
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-09-09 01:12:11',
  ),
  269 => 
  array (
    'id' => 296,
    'type' => 'three_section_text_1',
    'value' => 'Secure Payment Gateways',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-08-25 04:53:06',
  ),
  270 => 
  array (
    'id' => 297,
    'type' => 'three_section_text_2',
    'value' => '24/7 Customer Support',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-08-25 04:53:06',
  ),
  271 => 
  array (
    'id' => 298,
    'type' => 'three_section_text_3',
    'value' => 'Easy Return Policy',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-08-25 04:53:06',
  ),
  272 => 
  array (
    'id' => 299,
    'type' => 'three_section_short_text_1',
    'value' => '10+ gateways to ensure your security.',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-08-25 04:54:43',
  ),
  273 => 
  array (
    'id' => 300,
    'type' => 'three_section_short_text_2',
    'value' => 'Always our support team is available for you.',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-08-25 04:53:06',
  ),
  274 => 
  array (
    'id' => 301,
    'type' => 'three_section_short_text_3',
    'value' => 'If you\'re not satisfied, return it hassle-free.',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:24:31',
    'updated_at' => '2025-08-25 04:53:06',
  ),
  275 => 
  array (
    'id' => 302,
    'type' => 'best_seller_image',
    'value' => 133,
    'lang' => 'en',
    'created_at' => '2024-12-22 09:34:11',
    'updated_at' => '2024-12-22 09:34:11',
  ),
  276 => 
  array (
    'id' => 303,
    'type' => 'best_seller_title',
    'value' => 'Women Clothing & Fashion',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:34:11',
    'updated_at' => '2024-12-22 09:34:11',
  ),
  277 => 
  array (
    'id' => 304,
    'type' => 'best_seller_button',
    'value' => 'View All',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:34:11',
    'updated_at' => '2024-12-22 09:34:11',
  ),
  278 => 
  array (
    'id' => 305,
    'type' => 'best_seller_link',
    'value' => 'https://bumppabd.com/category/virtual-shopping-assistants-rljab',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:34:11',
    'updated_at' => '2024-12-24 18:52:45',
  ),
  279 => 
  array (
    'id' => 306,
    'type' => 'best_seller_section_title',
    'value' => 'BEST SELLERS',
    'lang' => NULL,
    'created_at' => '2024-12-22 09:34:59',
    'updated_at' => '2024-12-22 09:34:59',
  ),
  280 => 
  array (
    'id' => 307,
    'type' => 'best_seller_category_images',
    'value' => '["137","135","136","134"]',
    'lang' => 'en',
    'created_at' => '2024-12-23 11:47:11',
    'updated_at' => '2024-12-23 11:47:11',
  ),
  281 => 
  array (
    'id' => 308,
    'type' => 'best_seller_category_ilinks',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2024-12-23 11:47:11',
    'updated_at' => '2024-12-23 11:47:11',
  ),
  282 => 
  array (
    'id' => 309,
    'type' => 'best_seller_category_title',
    'value' => '["Imac 27 Inch","Headphone","Mobile Phone","Smart Watch"]',
    'lang' => 'en',
    'created_at' => '2024-12-23 11:53:08',
    'updated_at' => '2024-12-23 11:53:08',
  ),
  283 => 
  array (
    'id' => 310,
    'type' => 'best_seller_category_category',
    'value' => '["11","47","14","48"]',
    'lang' => 'en',
    'created_at' => '2024-12-23 11:53:08',
    'updated_at' => '2024-12-23 12:06:25',
  ),
  284 => 
  array (
    'id' => 311,
    'type' => 'best_seller_category_section_title',
    'value' => 'BEST SELLERS',
    'lang' => NULL,
    'created_at' => '2024-12-23 11:59:26',
    'updated_at' => '2024-12-23 11:59:26',
  ),
  285 => 
  array (
    'id' => 312,
    'type' => 'best_seller_celebrity_id',
    'value' => '["3"]',
    'lang' => 'en',
    'created_at' => '2024-12-23 12:38:20',
    'updated_at' => '2024-12-24 18:57:48',
  ),
  286 => 
  array (
    'id' => 313,
    'type' => 'best_seller_influencer_id',
    'value' => '["12"]',
    'lang' => 'en',
    'created_at' => '2024-12-23 12:42:44',
    'updated_at' => '2024-12-24 19:11:19',
  ),
  287 => 
  array (
    'id' => 314,
    'type' => 'featured_banner_title',
    'value' => 'Top Of The Week',
    'lang' => NULL,
    'created_at' => '2024-12-24 06:29:46',
    'updated_at' => '2024-12-24 06:29:46',
  ),
  288 => 
  array (
    'id' => 315,
    'type' => 'featured_button_link',
    'value' => 'https://bumppabd.com/category/beauty',
    'lang' => NULL,
    'created_at' => '2024-12-24 06:29:46',
    'updated_at' => '2024-12-24 19:05:08',
  ),
  289 => 
  array (
    'id' => 316,
    'type' => 'featured_product_image',
    'value' => 145,
    'lang' => 'en',
    'created_at' => '2024-12-24 06:30:41',
    'updated_at' => '2024-12-24 06:30:41',
  ),
  290 => 
  array (
    'id' => 317,
    'type' => 'featured_product_title',
    'value' => 'FEATURED PRODUCTS',
    'lang' => NULL,
    'created_at' => '2024-12-24 06:30:41',
    'updated_at' => '2024-12-24 06:30:41',
  ),
  291 => 
  array (
    'id' => 318,
    'type' => 'mix_section_category_category',
    'value' => 11,
    'lang' => 'en',
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:06:10',
  ),
  292 => 
  array (
    'id' => 319,
    'type' => 'mix_section_category_banner',
    'value' => 148,
    'lang' => 'en',
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 07:02:14',
  ),
  293 => 
  array (
    'id' => 320,
    'type' => 'mix_section_1_image',
    'value' => 133,
    'lang' => 'en',
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:09:57',
  ),
  294 => 
  array (
    'id' => 321,
    'type' => 'mix_section_best_seller_section1_title',
    'value' => 'Top Product',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:08:30',
  ),
  295 => 
  array (
    'id' => 322,
    'type' => 'mix_section_best_seller_section1_botton_title',
    'value' => 'Browse',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:09:22',
  ),
  296 => 
  array (
    'id' => 323,
    'type' => 'mix_section_best_seller_section1_botton_link',
    'value' => 'https://bumppabd.com/category/virtual-shopping-assistants-rljab',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:08:30',
  ),
  297 => 
  array (
    'id' => 324,
    'type' => 'mix_section_best_seller_section2_title',
    'value' => 'Top',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:09:22',
  ),
  298 => 
  array (
    'id' => 325,
    'type' => 'mix_section_best_seller_section2_botton_title',
    'value' => 'Browse',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:09:00',
  ),
  299 => 
  array (
    'id' => 326,
    'type' => 'mix_section_best_seller_section2_botton_link',
    'value' => 'https://bumppabd.com/category/virtual-shopping-assistants-rljab',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 19:08:30',
  ),
  300 => 
  array (
    'id' => 327,
    'type' => 'mix_section_best_seller_title',
    'value' => 'BEST SELLERS',
    'lang' => NULL,
    'created_at' => '2024-12-24 07:02:14',
    'updated_at' => '2024-12-24 07:02:14',
  ),
  301 => 
  array (
    'id' => 328,
    'type' => 'mix_section_2_image',
    'value' => 147,
    'lang' => 'en',
    'created_at' => '2024-12-24 11:51:44',
    'updated_at' => '2024-12-24 19:09:57',
  ),
  302 => 
  array (
    'id' => 329,
    'type' => 'link_section_image',
    'value' => '["151","152","150","149"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 12:17:49',
    'updated_at' => '2024-12-24 12:20:51',
  ),
  303 => 
  array (
    'id' => 330,
    'type' => 'link_section_description',
    'value' => '["ORDER PROTECTION","PAYMENT SOLUTION","INSPECTION","LOGISTICS SERVICE"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 12:19:02',
    'updated_at' => '2024-12-24 12:20:51',
  ),
  304 => 
  array (
    'id' => 331,
    'type' => 'link_section_title',
    'value' => '["Trade Assurance","Payment","Inspection solution","Ocean and air shipping"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 12:19:28',
    'updated_at' => '2024-12-24 12:20:51',
  ),
  305 => 
  array (
    'id' => 332,
    'type' => 'link_section_link',
    'value' => '["\\/","\\/","\\/","\\/"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 12:26:09',
    'updated_at' => '2024-12-24 12:26:09',
  ),
  306 => 
  array (
    'id' => 333,
    'type' => 'country_image',
    'value' => '["158","159","154","156","153","155"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 12:40:04',
    'updated_at' => '2024-12-24 12:41:24',
  ),
  307 => 
  array (
    'id' => 334,
    'type' => 'country_title',
    'value' => '["Japan","Usa","Italy","Malaysia","South Korea","Vietnam"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 12:40:04',
    'updated_at' => '2024-12-24 12:41:24',
  ),
  308 => 
  array (
    'id' => 335,
    'type' => 'review_count',
    'value' => '["5"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 13:04:44',
    'updated_at' => '2024-12-24 13:04:44',
  ),
  309 => 
  array (
    'id' => 336,
    'type' => 'review_description',
    'value' => '["Slate helps you see how many more days you need to work to reach your financial goal.Slate helps you see how many more days you need to work to reach your financial goal."]',
    'lang' => 'en',
    'created_at' => '2024-12-24 13:04:44',
    'updated_at' => '2024-12-24 13:04:44',
  ),
  310 => 
  array (
    'id' => 337,
    'type' => 'review_image',
    'value' => '["160"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 13:04:44',
    'updated_at' => '2024-12-24 13:04:44',
  ),
  311 => 
  array (
    'id' => 338,
    'type' => 'review_name',
    'value' => '["Regina Miles"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 13:04:44',
    'updated_at' => '2024-12-24 13:04:44',
  ),
  312 => 
  array (
    'id' => 339,
    'type' => 'review_designation',
    'value' => '["Founder at Bumppa"]',
    'lang' => 'en',
    'created_at' => '2024-12-24 13:04:44',
    'updated_at' => '2024-12-24 13:04:44',
  ),
  313 => 
  array (
    'id' => 340,
    'type' => 'why_join_title',
    'value' => 'Why Join?',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  314 => 
  array (
    'id' => 341,
    'type' => 'how_it_works_title',
    'value' => 'How It Works',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  315 => 
  array (
    'id' => 342,
    'type' => 'why_join_card_1_title',
    'value' => 'Global Reach',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  316 => 
  array (
    'id' => 343,
    'type' => 'why_join_card_1_desc',
    'value' => 'Connect with buyers across diaspora communities worldwide.',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  317 => 
  array (
    'id' => 344,
    'type' => 'why_join_card_2_title',
    'value' => 'Seller Tools',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  318 => 
  array (
    'id' => 345,
    'type' => 'why_join_card_2_desc',
    'value' => 'Manage products, track payouts, and grow your store.',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  319 => 
  array (
    'id' => 346,
    'type' => 'why_join_card_3_title',
    'value' => 'Support',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:58',
    'updated_at' => '2025-05-05 09:26:58',
  ),
  320 => 
  array (
    'id' => 347,
    'type' => 'why_join_card_3_desc',
    'value' => 'Real onboarding help and tips for success.',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  321 => 
  array (
    'id' => 348,
    'type' => 'how_it_works_step_1_title',
    'value' => 'Step 1',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  322 => 
  array (
    'id' => 349,
    'type' => 'how_it_works_step_1_desc',
    'value' => 'Create your vendor account',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  323 => 
  array (
    'id' => 350,
    'type' => 'how_it_works_step_2_title',
    'value' => 'Step 2',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  324 => 
  array (
    'id' => 351,
    'type' => 'how_it_works_step_2_desc',
    'value' => 'Upload your products',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  325 => 
  array (
    'id' => 352,
    'type' => 'how_it_works_step_3_title',
    'value' => 'Step 3',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  326 => 
  array (
    'id' => 353,
    'type' => 'how_it_works_step_3_desc',
    'value' => 'Start selling and receive payouts',
    'lang' => NULL,
    'created_at' => '2025-05-05 09:26:59',
    'updated_at' => '2025-05-05 09:26:59',
  ),
  327 => 
  array (
    'id' => 354,
    'type' => 'flash_deal_banner',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2025-08-19 02:38:10',
    'updated_at' => '2025-08-19 02:38:10',
  ),
  328 => 
  array (
    'id' => 355,
    'type' => 'flash_deal_banner_small',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2025-08-19 02:38:10',
    'updated_at' => '2025-08-19 02:38:10',
  ),
  329 => 
  array (
    'id' => 356,
    'type' => 'footer_title',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2025-08-19 03:04:03',
    'updated_at' => '2025-08-19 03:06:13',
  ),
  330 => 
  array (
    'id' => 357,
    'type' => 'footer_description',
    'value' => NULL,
    'lang' => 'en',
    'created_at' => '2025-08-19 03:04:03',
    'updated_at' => '2025-08-19 03:06:13',
  ),
  331 => 
  array (
    'id' => 358,
    'type' => 'contact_address',
    'value' => '79 Sleepy Hollow St. Jamaica, New York 1432',
    'lang' => 'en',
    'created_at' => '2025-08-19 03:09:19',
    'updated_at' => '2025-08-19 03:49:29',
  ),
  332 => 
  array (
    'id' => 359,
    'type' => 'widget_one',
    'value' => 'Quick Link',
    'lang' => 'en',
    'created_at' => '2025-08-19 03:20:18',
    'updated_at' => '2025-08-19 04:10:03',
  ),
  333 => 
  array (
    'id' => 360,
    'type' => 'widget_one_labels',
    'value' => '["Privacy Policy","Return & Refund Policy","Terms & Conditions","Contact us","About Us"]',
    'lang' => 'en',
    'created_at' => '2025-08-19 03:20:18',
    'updated_at' => '2025-08-19 04:10:03',
  ),
  334 => 
  array (
    'id' => 361,
    'type' => 'frontend_copyright_text',
    'value' => '© 2025 All Rights Reserved.',
    'lang' => 'en',
    'created_at' => '2025-08-19 04:01:03',
    'updated_at' => '2025-08-19 04:02:05',
  ),
  335 => 
  array (
    'id' => 362,
    'type' => 'seller_app_link',
    'value' => NULL,
    'lang' => NULL,
    'created_at' => '2025-08-19 04:01:03',
    'updated_at' => '2025-08-19 04:01:03',
  ),
  336 => 
  array (
    'id' => 363,
    'type' => 'vendor_commission_activation',
    'value' => 1,
    'lang' => NULL,
    'created_at' => '2025-09-05 03:37:08',
    'updated_at' => '2025-09-05 03:37:23',
  ),
);

        if (empty($rows)) return;

        // If rows have 'id' column, use upsert by id to be idempotent
        if (array_key_exists('id', $rows[0])) {
            DB::table('business_settings')->upsert($rows, ['id']);
            return;
        }

        // Fallback: attempt simple insert with ignore on duplicate key via raw SQL
        foreach ($rows as $r) {
            try {
                DB::table('business_settings')->insert($r);
            } catch (\Exception $e) {
                // ignore duplicates or errors
            }
        }
    }
}
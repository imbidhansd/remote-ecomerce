<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ImportedDumpDataSeeder extends Seeder
{
    public function run()
    {
        // Call per-table imported seeders (idempotent)
        $this->call([
            \Database\Seeders\Imported\AddonsSeeder::class,
            \Database\Seeders\Imported\AddressesSeeder::class,
            \Database\Seeders\Imported\AffiliateConfigsSeeder::class,
            \Database\Seeders\Imported\AffiliateOptionsSeeder::class,
            \Database\Seeders\Imported\AffiliatePaymentsSeeder::class,
            \Database\Seeders\Imported\AffiliateUsersSeeder::class,
            \Database\Seeders\Imported\AttributesSeeder::class,
            \Database\Seeders\Imported\AttributeTranslationsSeeder::class,
            \Database\Seeders\Imported\AttributeValuesSeeder::class,
            \Database\Seeders\Imported\BlogsSeeder::class,
            \Database\Seeders\Imported\BlogCategoriesSeeder::class,
            \Database\Seeders\Imported\BrandsSeeder::class,
            \Database\Seeders\Imported\BrandTranslationsSeeder::class,
            \Database\Seeders\Imported\BusinessSettingsSeeder::class,
            \Database\Seeders\Imported\CartsSeeder::class,
            \Database\Seeders\Imported\CategoriesSeeder::class,
            \Database\Seeders\Imported\CategoryTranslationsSeeder::class,
            \Database\Seeders\Imported\ColorsSeeder::class,
            \Database\Seeders\Imported\CombinedOrdersSeeder::class,
            \Database\Seeders\Imported\CountriesSeeder::class,
            \Database\Seeders\Imported\CurrenciesSeeder::class,
            \Database\Seeders\Imported\CustomAlertsSeeder::class,
            \Database\Seeders\Imported\DynamicPopupsSeeder::class,
            \Database\Seeders\Imported\FlashDealsSeeder::class,
            \Database\Seeders\Imported\FlashDealProductsSeeder::class,
            \Database\Seeders\Imported\FlashDealTranslationsSeeder::class,
            \Database\Seeders\Imported\HomeCategoriesSeeder::class,
            \Database\Seeders\Imported\ServiceCategoriesSeeder::class,
            \Database\Seeders\Imported\SellerPackageCategoriesSeeder::class,
            \Database\Seeders\Imported\SellerPackagesSeeder::class,
            \Database\Seeders\Imported\LanguagesSeeder::class,
            \Database\Seeders\Imported\LastViewedProductsSeeder::class,
            \Database\Seeders\Imported\ModelHasRolesSeeder::class,
            \Database\Seeders\Imported\NotificationsSeeder::class,
            \Database\Seeders\Imported\NotificationTypesSeeder::class,
            \Database\Seeders\Imported\OrdersSeeder::class,
            \Database\Seeders\Imported\OrderDetailsSeeder::class,
            \Database\Seeders\Imported\OtpConfigurationsSeeder::class,
            \Database\Seeders\Imported\PagesSeeder::class,
            \Database\Seeders\Imported\PageTranslationsSeeder::class,
            \Database\Seeders\Imported\PaymentMethodsSeeder::class,
            \Database\Seeders\Imported\PermissionsSeeder::class,
            \Database\Seeders\Imported\PickupPointsSeeder::class,
            \Database\Seeders\Imported\PickupPointTranslationsSeeder::class,
            \Database\Seeders\Imported\ProductsSeeder::class,
            \Database\Seeders\Imported\ProductCategoriesSeeder::class,
            \Database\Seeders\Imported\ProductStocksSeeder::class,
            \Database\Seeders\Imported\ProductTaxesSeeder::class,
            \Database\Seeders\Imported\ProductTranslationsSeeder::class,
            \Database\Seeders\Imported\ReviewsSeeder::class,
            \Database\Seeders\Imported\RolesSeeder::class,
            \Database\Seeders\Imported\RoleHasPermissionsSeeder::class,
            \Database\Seeders\Imported\RoleTranslationsSeeder::class,
            \Database\Seeders\Imported\SearchesSeeder::class,
            \Database\Seeders\Imported\SellersSeeder::class,
            \Database\Seeders\Imported\ShopsSeeder::class,
            \Database\Seeders\Imported\ShopBlocksSeeder::class,
            \Database\Seeders\Imported\SmsTemplatesSeeder::class,
            \Database\Seeders\Imported\StaffSeeder::class,
            \Database\Seeders\Imported\StatesSeeder::class,
            \Database\Seeders\Imported\SubscribersSeeder::class,
            \Database\Seeders\Imported\TaxesSeeder::class,
            \Database\Seeders\Imported\UploadsSeeder::class,
            \Database\Seeders\Imported\UsersSeeder::class,
            \Database\Seeders\Imported\WishlistsSeeder::class
        ]);

        // Project individual seeders (idempotent): ensure they also run during imported dump
        // Order: categories/packages first, then service data, then permission assignments
            $localSeeders = [
                \Database\Seeders\ServiceCategorySeeder::class,
                \Database\Seeders\ServiceSeeder::class,
                \Database\Seeders\AssignPermissionsToAdminSeeder::class,
                \Database\Seeders\AssignServiceCategoryPermissionsToAdminSeeder::class,
            ];

            // Only run SellerPackageSeeder if the expected schema is present to avoid errors on imported DBs
            if (Schema::hasTable('seller_packages') && Schema::hasColumn('seller_packages', 'slug')) {
                array_splice($localSeeders, 1, 0, [\Database\Seeders\SellerPackageSeeder::class]);
            }

            $this->call($localSeeders);
    }
}
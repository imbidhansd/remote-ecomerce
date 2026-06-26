<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Shop;
use App\Models\SellerPackage;
use App\Models\SellerPackagePayment;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ManageSubscriptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_with_permission_can_view_subscriptions()
    {
        // Create role & permission
        $role = Role::create(['name' => 'Super Admin']);
        $permission = Permission::create(['name' => 'manage_subscriptions']);
        $role->givePermissionTo($permission);

        // Create admin user
        $admin = User::factory()->create(['user_type' => 'admin']);
        $admin->assignRole($role);

        // Create package and shop
        $package = SellerPackage::factory()->create(['name' => 'Test Pack', 'price' => 10, 'duration' => 30]);
        $user = User::factory()->create(['user_type' => 'seller']);
        $shop = Shop::create(['user_id' => $user->id, 'name' => 'Test Shop', 'seller_package_id' => $package->id]);

        // Create payment
        SellerPackagePayment::create(['user_id' => $user->id, 'seller_package_id' => $package->id, 'amount' => 10]);

        $response = $this->actingAs($admin)->get(route('subscriptions.index'));
        $response->assertStatus(200);
        $response->assertSeeText('Manage Subscriptions');
        $response->assertSeeText('Test Pack');
    }
}



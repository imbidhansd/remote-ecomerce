<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SellerPackage;
use Illuminate\Support\Facades\Session;
use App\Models\Shop;

class StorePlanController extends Controller
{
    public function __construct()
    {
        // keep basic seller middleware (no 'verified' here so unverified sellers can access)
        $this->middleware(['seller', 'user', 'prevent-back-history']);
    }

    /**
     * Show the choose store plan page.
     */
    public function choose(Request $request)
    {
        $packages = SellerPackage::where('status', 1)->orderBy('price', 'asc')->get();
        $user = auth()->user();
        $shopVendor = null;
        if ($user && isset($user->shop) && $user->shop) {
            $shopVendor = $user->shop->vendor_type ?? null;
        }
        $vendorType = $user->vendor_type ?? $shopVendor ?? null;

        // store vendor type in session so flow can resume across requests
        if (!empty($vendorType)) {
            Session::put('current_vendor_type', $vendorType);
        }

        // Load active parent seller package categories for tabs (parent_id == null)
        try {
            $parentCategories = \App\Models\SellerPackageCategory::where('status', 1)->whereNull('parent_id')->orderBy('name')->get();
        } catch (\Throwable $e) {
            // Fallback to empty collection if model/table missing
            \Log::warning('Could not load seller package categories: ' . $e->getMessage());
            $parentCategories = collect();
        }

        return view('seller.store_plan.choose', compact('packages', 'vendorType', 'parentCategories'));
    }

    /**
     * Assign a free package to the seller immediately.
     */
    public function assignPackage(Request $request)
    {
        $request->validate([
            'package_id' => 'required|integer|exists:seller_packages,id',
        ]);

        $package = SellerPackage::find($request->package_id);

        if (! $package) {
            return back()->with('error', translate('Package not found'));
        }

        if ($package->price > 0) {
            return back()->with('error', translate('This package requires payment.'));
        }

        // Use helper to assign package (creates payment record and sets shop limits)
        try {
            seller_purchase_payment_done(auth()->id(), $package->id, 'free', json_encode(['assigned_via' => 'choose_plan']));
        } catch (\Exception $e) {
            \Log::error('Failed to assign seller package: ' . $e->getMessage());
            return back()->with('error', translate('Failed to assign package.'));
        }

        return redirect()->route('seller.dashboard')->with('success', translate('Package assigned successfully.'));
    }

    /**
     * Start paid package flow by redirecting to payments.create with package query.
     */
    public function startPackagePayment($id)
    {
        $package = SellerPackage::find($id);
        if (! $package) {
            return back()->with('error', translate('Package not found'));
        }

        // Redirect to payments create with package_id as query param; payment controller should handle it.
        return redirect()->route('seller.payments.create', ['package_id' => $package->id]);
    }

    /**
     * Handle selection of a package (remember in session and route seller accordingly).
     */
    public function selectPackage(Request $request)
    {
        try {
            $request->validate([
                'package_id' => 'required|integer|exists:seller_packages,id',
            ]);

            $package = SellerPackage::find($request->package_id);
            if (! $package) {
                return back()->with('error', translate('Package not found'));
            }

            // Store minimal package details in session
            Session::put('selected_store_package', [
                'id' => $package->id,
                'price' => $package->price,
                'duration' => $package->duration,
                'name' => $package->name ?? (method_exists($package, 'getTranslation') ? $package->getTranslation('name') : $package->name)
            ]);

            // Determine vendor type from authenticated user/shop only (do not rely on session or form)
            $user = auth()->user();
            $shopVendor = null;
            if ($user && isset($user->shop) && $user->shop) {
                $shopVendor = $user->shop->vendor_type ?? null;
            }

            // Also fetch a fresh value from DB to avoid any stale/cached model values
            $freshVendor = null;
            if ($user && isset($user->id)) {
                try {
                    $freshVendor = \App\Models\User::where('id', $user->id)->value('vendor_type');
                } catch (\Throwable $ex) {
                    // In case of any DB issue, fall back to in-memory value
                    $freshVendor = $user->vendor_type ?? null;
                }
            }

            $vendorType = $freshVendor ?? $user->vendor_type ?? $shopVendor ?? null;

            // Normalize vendorType (trim strings) to avoid whitespace mismatch
            if (is_string($vendorType)) {
                $vendorType = trim($vendorType);
            }

            // Debug logging: show in-memory user value and fresh DB value so we can trace discrepancies
            \Log::info('StorePlanController::selectPackage computed vendor', [
                'user_id' => optional($user)->id,
                'in_memory_user_vendor_type' => $user->vendor_type ?? null,
                'fresh_db_vendor_type' => $freshVendor,
                'shop_vendor_type' => $shopVendor,
                'computed_vendor_type' => $vendorType,
                'package_id' => $package->id,
            ]);

            // If service provider (vendor_5) - go to choose service category first
            if ($vendorType === 'vendor_5') {
                return redirect()->route('seller.shop.choose_service_category');
            }

            // Non-service providers: continue to payment flow (even for free packages we want to run through payment process)
            return redirect()->route('seller.shop.start_package_payment', ['id' => $package->id]);
        } catch (\Throwable $e) {
            \Log::error('Error in selectPackage: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', translate('Something went wrong.'))->with('exception_message', $e->getMessage());
        }
    }

    /**
     * Show the choose service category page for service providers.
     */
    public function chooseServiceCategory(Request $request)
    {
        $selected = Session::get('selected_store_package');
        if (empty($selected)) {
            return redirect()->route('seller.shop.choose_plan')->with('error', translate('Please select a package first.'));
        }

        // Load active service categories and pass to view
        try {
            $categories = \App\Models\ServiceCategory::where('status', 1)->orderBy('name')->get();
        } catch (\Throwable $e) {
            // If service category table is missing or DB error, fall back to empty collection
            \Log::warning('Could not load service categories: ' . $e->getMessage());
            $categories = collect();
        }

        return view('seller.store_plan.choose_service_category', ['selected' => $selected, 'categories' => $categories]);
    }

    /**
     * Store chosen service category and continue purchase/assignment.
     */
    public function storeServiceCategory(Request $request)
    {
        $request->validate([
            'service_category' => 'required|string|max:191',
        ]);

        $category = $request->service_category;
        Session::put('selected_service_category', ['name' => $category]);

        $selected = Session::get('selected_store_package');
        if (empty($selected)) {
            return redirect()->route('seller.shop.choose_plan')->with('error', translate('Please select a package first.'));
        }

        // Save category to shop if possible (optional persistence)
        try {
            $shop = Shop::where('user_id', auth()->id())->first();
            if ($shop) {
                $shop->service_category = $category;
                $shop->save();
            }
        } catch (\Throwable $th) {
            // non-fatal
            \Log::warning('Failed to persist service category on shop: ' . $th->getMessage());
        }

        // Continue to payment flow for all packages (including free ones) so payment pipeline can handle zero-priced packages consistently
        return redirect()->route('seller.shop.start_package_payment', ['id' => $selected['id']]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SellerPackage;
use App\Models\SellerPackageCategory;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Seller\StorePlanController;

class NewregController extends Controller
{
    public function create(Request $request)
    {
        // dd($request->all());
        // Read incoming marketplace_category_id (sent by marketplace dropdown)
        $selectedMarketplaceCategoryId = $request->get('marketplace_category_id');

        // Base packages query
        $packagesQuery = SellerPackage::with('subcategory')->where('status', 1);

        $selectedCat = null;
        if (!empty($selectedMarketplaceCategoryId) && class_exists(SellerPackageCategory::class)) {
            $selectedCat = SellerPackageCategory::find($selectedMarketplaceCategoryId);
            if ($selectedCat) {
                $packagesQuery = $packagesQuery->where(function ($q) use ($selectedCat) {
                    $q->where('subcategory_id', $selectedCat->id)
                        ->orWhereHas('subcategory', function ($q2) use ($selectedCat) {
                            $q2->where('parent_id', $selectedCat->id);
                        });
                });
            }
        }

        $packages = $packagesQuery->orderByDesc('id')->get();

        $parentCategories = [];
        if (class_exists(SellerPackageCategory::class)) {
            $parentCategories = SellerPackageCategory::where(function ($q) {
                $q->whereNull('parent_id')->orWhere('parent_id', 0);
            })->where('status', 1)->get();
        }

        return view('newreg', compact('packages', 'parentCategories', 'selectedMarketplaceCategoryId', 'selectedCat'));
    }

    public function store(Request $request)
    {
        // Handle form submission
        // Example:
        // dd($request->all());

        return back()->with('success', 'Registration successful!');
    }

    /**
     * Handle "Choose" click from the New Registration Store Plan tab.
     * - If no user is logged in: redirect to seller login.
     * - If logged in user is not a seller: show error message.
     * - If logged in seller: reuse existing seller store plan flow (StorePlanController::selectPackage)
     *   to assign the package and redirect into the payment UI.
     */
    public function choosePackage(Request $request)
    {
        $request->validate([
            'package_id' => 'required|integer|exists:seller_packages,id',
        ]);

        // If not logged in, send to seller login page
        if (!Auth::check()) {
            // Optionally we could remember intended package in session, but requirement only asks to redirect
            return redirect()->route('seller.login')
                ->with('error', translate('Please log in as a seller to choose a package.'));
        }

        $user = Auth::user();

        // If logged in but not a seller-like user (seller or service_provider), block with error
        if (!method_exists($user, 'isSellerLike') || !$user->isSellerLike()) {
            return back()->with('error', translate('You are not a seller.'));
        }

        // Reuse existing seller store-plan flow to handle package selection and payment redirect
        /** @var \App\Http\Controllers\Seller\StorePlanController $storePlanController */
        $storePlanController = app(StorePlanController::class);

        return $storePlanController->selectPackage($request);
    }
}



?>

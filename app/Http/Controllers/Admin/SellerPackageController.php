<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SellerPackage;
use App\Models\SellerPackageCategory;

class SellerPackageController extends Controller
{
    /**
     * Display a listing of the seller packages inside the admin layout.
     */
    public function index(Request $request)
    {
        $perpage = (int) $request->get('perpage', 15);
        $q = trim($request->get('q', ''));

        $query = SellerPackage::with(['subcategory.parent'])->orderByDesc('id');

        if (!empty($q)) {
            $query->where(function ($where) use ($q) {
                $where->where('services', 'like', "%{$q}%")
                    ->orWhere('price', 'like', "%{$q}%")
                    ->orWhere('commission_rate', 'like', "%{$q}%")
                    ->orWhere('duration', 'like', "%{$q}%")
                    ->orWhere('visibility', 'like', "%{$q}%")
                    ->orWhere('analytics', 'like', "%{$q}%")
                    ->orWhere('support', 'like', "%{$q}%")
                    ->orWhere('extras', 'like', "%{$q}%")
                    ->orWhereHas('subcategory', function ($sq) use ($q) {
                        $sq->where('name', 'like', "%{$q}%")
                           ->orWhereHas('parent', function ($sp) use ($q) {
                               $sp->where('name', 'like', "%{$q}%");
                           });
                    });
            });
        }

        $seller_packages = $query->paginate($perpage)->appends(['perpage' => $perpage, 'q' => $q]);

        return view('backend.seller_packages.index', compact('seller_packages'));
    }

    public function create()
    {
        // Load parent categories with their children so we can render an optgroup grouped select
        $categories = SellerPackageCategory::whereNull('parent_id')->with(['children' => function($q){ $q->orderBy('name'); }])->orderBy('name')->get();
        return view('backend.seller_packages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Minimal store implementation; keep validation and logic small so admin can add packages.
        $data = $request->validate([
            'price' => 'required|numeric|min:0',
            'product_upload_limit' => 'nullable|integer|min:0',
            'subcategory_id' => 'nullable|integer|exists:seller_package_categories,id',
            'duration' => 'nullable|integer|min:0',
            'services' => 'nullable|string|max:191',
            'visibility' => 'nullable|string|max:191',
            'analytics' => 'nullable|string|max:191',
            'support' => 'nullable|string|max:191',
            'extras' => 'nullable|string',
            'commission_rate' => 'nullable|numeric|min:0',
        ]);

    $package = new SellerPackage();
    $package->subcategory_id = $data['subcategory_id'] ?? null;
        $package->price = $data['price'];
        $package->product_upload_limit = $data['product_upload_limit'] ?? 0;
        $package->duration = $data['duration'] ?? 0;
        $package->services = $data['services'] ?? null;
        $package->visibility = $data['visibility'] ?? null;
        $package->analytics = $data['analytics'] ?? null;
        $package->support = $data['support'] ?? null;
        $package->extras = $data['extras'] ?? null;
        $package->commission_rate = $data['commission_rate'] ?? 0;
    // New packages should be active by default
    $package->status = 1;
        $package->save();

        return redirect()->route('seller_packages.index')->with('success', translate('Package has been inserted successfully'));
    }

    public function edit($id)
    {
        $package = SellerPackage::findOrFail($id);
        // Load parent categories with children for grouped dropdown
        $categories = SellerPackageCategory::whereNull('parent_id')->with(['children' => function($q){ $q->orderBy('name'); }])->orderBy('name')->get();
        return view('backend.seller_packages.edit', compact('package', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $package = SellerPackage::findOrFail($id);
        $data = $request->validate([
            'price' => 'required|numeric|min:0',
            'product_upload_limit' => 'nullable|integer|min:0',
            'subcategory_id' => 'nullable|integer|exists:seller_package_categories,id',
            'duration' => 'nullable|integer|min:0',
            'services' => 'nullable|string|max:191',
            'visibility' => 'nullable|string|max:191',
            'analytics' => 'nullable|string|max:191',
            'support' => 'nullable|string|max:191',
            'extras' => 'nullable|string',
            'commission_rate' => 'nullable|numeric|min:0',
        ]);

        // Map price into model
    $package->price = $data['price'];
    $package->subcategory_id = $data['subcategory_id'] ?? $package->subcategory_id;
        $package->product_upload_limit = $data['product_upload_limit'] ?? 0;
        $package->duration = $data['duration'] ?? 0;
        $package->services = $data['services'] ?? $package->services;
        $package->visibility = $data['visibility'] ?? $package->visibility ?? null;
        $package->analytics = $data['analytics'] ?? $package->analytics ?? null;
        $package->support = $data['support'] ?? $package->support;
        $package->extras = $data['extras'] ?? $package->extras;
        $package->commission_rate = $data['commission_rate'] ?? $package->commission_rate ?? 0;
        $package->save();

        return redirect()->route('seller_packages.index')->with('success', translate('Package has been updated successfully'));
    }

    public function destroy($id)
    {
        $package = SellerPackage::findOrFail($id);
        $package->delete();
        return redirect()->route('seller_packages.index')->with('success', translate('Package has been deleted successfully'));
    }

    /**
     * Toggle active/inactive status for a package.
     */
    public function toggleStatus($id)
    {
        $package = SellerPackage::findOrFail($id);
        $package->status = $package->status ? 0 : 1;
        $package->save();

        return redirect()->route('seller_packages.index')->with('success', translate('Package status updated'));
    }
}

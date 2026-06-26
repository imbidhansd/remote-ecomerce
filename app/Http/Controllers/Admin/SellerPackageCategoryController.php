<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SellerPackageCategory;

class SellerPackageCategoryController extends Controller
{
    public function index()
    {
        $categories = SellerPackageCategory::with('parent')->orderBy('parent_id')->orderBy('name')->get();
        return view('backend.seller_package_categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = SellerPackageCategory::whereNull('parent_id')->orderBy('name')->get();
        return view('backend.seller_package_categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'details' => 'nullable|string',
            'parent_id' => 'nullable|integer|exists:seller_package_categories,id',
        ]);

        $data['status'] = $request->input('status', 1);
        SellerPackageCategory::create($data);

        return redirect()->route('seller_package_categories.index')->with('success', translate('Category created'));
    }

    public function edit($id)
    {
        $category = SellerPackageCategory::findOrFail($id);
        $parents = SellerPackageCategory::whereNull('parent_id')->where('id', '!=', $id)->orderBy('name')->get();
        return view('backend.seller_package_categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, $id)
    {
        $category = SellerPackageCategory::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'details' => 'nullable|string',
            'parent_id' => 'nullable|integer|exists:seller_package_categories,id',
        ]);

        // Prevent self parent
        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            unset($data['parent_id']);
        }

        $data['status'] = $request->input('status', $category->status ?? 1);

        $category->update($data);

        return redirect()->route('seller_package_categories.index')->with('success', translate('Category updated'));
    }

    public function destroy($id)
    {
        $category = SellerPackageCategory::findOrFail($id);
        // Reassign children to null (they become top-level) before deleting
        foreach ($category->children as $child) {
            $child->parent_id = null;
            $child->save();
        }
        $category->delete();
        return redirect()->route('seller_package_categories.index')->with('success', translate('Category deleted'));
    }

    /**
     * Toggle active/inactive status for a category.
     */
    public function toggleStatus($id)
    {
        $category = SellerPackageCategory::findOrFail($id);
        $category->status = $category->status ? 0 : 1;
        $category->save();

        return redirect()->route('seller_package_categories.index')->with('success', translate('Category status updated'));
    }
}

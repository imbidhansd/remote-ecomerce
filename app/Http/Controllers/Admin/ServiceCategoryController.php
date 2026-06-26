<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;

class ServiceCategoryController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::orderBy('id', 'desc')->get();
        return view('backend.service_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('backend.service_categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'icon' => 'nullable|string|max:255',
            'name' => 'required|string|max:191',
            'description' => 'nullable|string'
        ]);

        ServiceCategory::create($data + ['status' => 1]);

        return redirect()->route('service_categories.index')->with('success', translate('Service category created'));
    }

    public function edit($id)
    {
        $category = ServiceCategory::findOrFail($id);
        return view('backend.service_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = ServiceCategory::findOrFail($id);
        $data = $request->validate([
            'icon' => 'nullable|string|max:255',
            'name' => 'required|string|max:191',
            'description' => 'nullable|string'
        ]);

        $category->update($data);

        return redirect()->route('service_categories.index')->with('success', translate('Service category updated'));
    }

    public function destroy($id)
    {
        $category = ServiceCategory::findOrFail($id);
        $category->delete();
        return redirect()->route('service_categories.index')->with('success', translate('Service category deleted'));
    }

    public function toggleStatus($id)
    {
        $category = ServiceCategory::findOrFail($id);
        $category->status = $category->status ? 0 : 1;
        $category->save();

        return redirect()->route('service_categories.index')->with('success', translate('Service category status updated'));
    }
}

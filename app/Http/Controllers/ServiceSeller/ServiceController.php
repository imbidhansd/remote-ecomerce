<?php

namespace App\Http\Controllers\ServiceSeller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of services (ServiceSeller area).
     */
    public function index(Request $request)
    {
        // Load active service categories for the category pill list
        $categories = ServiceCategory::where('status', 1)->get();

        // Optional category filter (based on seller's chosen category stored on their Shop)
        $selectedCategory = $request->query('category');
        
        // Search term from query string
        $searchTerm = $request->query('search');

        // Query active services to display on public index
        $services = Service::with(['user' => function ($q) {
                $q->with('shop');
            }])
            ->withCount('menuItems')
            ->where('is_active', true)
            ->when($selectedCategory, function ($q) use ($selectedCategory) {
                $q->whereHas('user.shop', function ($sq) use ($selectedCategory) {
                    $sq->where('service_category', $selectedCategory);
                });
            })
            ->when($searchTerm, function ($q) use ($searchTerm) {
                $q->where(function ($query) use ($searchTerm) {
                    // Search in service title and description
                    $query->where('title', 'LIKE', "%{$searchTerm}%")
                          ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                          // Search in category name and description via shop relationship
                          ->orWhereHas('user.shop', function ($sq) use ($searchTerm) {
                              // Get category names that match the search term in name or description
                              $matchingCategoryNames = ServiceCategory::where('status', 1)
                                  ->where(function ($catQuery) use ($searchTerm) {
                                      $catQuery->where('name', 'LIKE', "%{$searchTerm}%")
                                               ->orWhere('description', 'LIKE', "%{$searchTerm}%");
                                  })
                                  ->pluck('name')
                                  ->toArray();
                              
                              // Match services where shop's service_category is in the matching categories
                              if (!empty($matchingCategoryNames)) {
                                  $sq->whereIn('service_category', $matchingCategoryNames);
                              } else {
                                  // If no categories match, this condition should not match anything
                                  $sq->whereRaw('1 = 0');
                              }
                          });
                });
            })
            ->latest()
            ->paginate(12);

        // Preserve filters across pagination
        $services->appends($request->query());

        return view('frontend.service_seller.index', compact('categories', 'services', 'selectedCategory'));
    }

    /**
     * Display service details page.
     */
    public function details(Request $request)
    {
        // Legacy path without a slug: try to show the most recent active service or redirect to index
        $first = Service::where('is_active', true)->latest()->first();
        if ($first) {
            return redirect()->route('services.show', $first->slug);
        }
        return redirect()->route('services.index');
    }

    /**
     * Show a specific service by slug on the public details page.
     */
    public function show(string $slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->with(['menuItems' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->firstOrFail();

        // Load categories so the header/categories block is dynamic on details page as well
        $categories = ServiceCategory::where('status', 1)->get();

        return view('frontend.service_seller.details', compact('service', 'categories'));
    }
}

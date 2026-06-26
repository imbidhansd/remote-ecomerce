<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Upload;
use Illuminate\Validation\Rule;
use App\Models\ServiceMenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Service::class, 'service');
    }

    // List current user's services
    public function index(Request $request)
    {
        $user = Auth::user();
        $services = Service::withCount('menuItems')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->paginate(15);

        return view('seller.services.index', compact('services'));
    }

    // Show create form
    public function create()
    {
        return view('seller.services.create');
    }

    // Store new service
    public function store(Request $request)
    {
        $this->authorize('create', Service::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'policies' => ['nullable', 'string'],
            'banner_image' => [
                'nullable',
                'integer',
                Rule::exists('uploads', 'id')->where(function ($query) {
                    $query->where('type', 'image');
                }),
            ],
            'banner_image_file' => ['nullable', 'image', 'max:2048'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service = new Service();
        $service->user_id = Auth::id();
        $service->title = $validated['title'];
        $service->slug = Service::generateUniqueSlug($validated['title']);
        $service->description = $validated['description'] ?? null;
        $service->policies = $validated['policies'] ?? null;
        $service->price_from = $validated['price_from'] ?? null;
        $service->is_active = (bool) ($validated['is_active'] ?? true);
        // set banner image upload id if provided via hidden id
        $service->banner_image = isset($validated['banner_image']) ? intval($validated['banner_image']) : null;
        // handle simple file upload if provided (preferred)
        if ($request->hasFile('banner_image_file')) {
            $file = $request->file('banner_image_file');
            $path = $file->store('uploads/all', 'public');
            $upload = Upload::create([
                'file_original_name' => $file->getClientOriginalName(),
                'file_name' => $path,
                'user_id' => Auth::id(),
                'file_size' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'type' => 'image',
            ]);
            $service->banner_image = $upload->id;
        }
        $service->save();

        return redirect()->route('seller.services.edit', $service)
            ->with('success', translate('Service created successfully'));
    }

    // Show edit form (also lists menu items)
    public function edit(Service $service)
    {
        $service->load('menuItems');
        return view('seller.services.edit', compact('service'));
    }

    // Update service
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'policies' => ['nullable', 'string'],
            'banner_image' => [
                'nullable',
                'integer',
                Rule::exists('uploads', 'id')->where(function ($query) {
                    $query->where('type', 'image');
                }),
            ],
            'banner_image_file' => ['nullable', 'image', 'max:2048'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Update slug only if title changed
        if ($service->title !== $validated['title']) {
            $service->slug = Service::generateUniqueSlug($validated['title']);
        }

        $service->title = $validated['title'];
        $service->description = $validated['description'] ?? null;
        $service->policies = $validated['policies'] ?? null;
        $service->price_from = $validated['price_from'] ?? null;
        $service->banner_image = isset($validated['banner_image']) ? intval($validated['banner_image']) : null;
        if ($request->hasFile('banner_image_file')) {
            $file = $request->file('banner_image_file');
            $path = $file->store('uploads/all', 'public');
            $upload = Upload::create([
                'file_original_name' => $file->getClientOriginalName(),
                'file_name' => $path,
                'user_id' => Auth::id(),
                'file_size' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'type' => 'image',
            ]);
            $service->banner_image = $upload->id;
        }
        $service->is_active = (bool) ($validated['is_active'] ?? false);
        $service->save();

        return redirect()->route('seller.services.edit', $service)
            ->with('success', translate('Service updated successfully'));
    }

    // Delete service
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('seller.services.index')
            ->with('success', translate('Service deleted successfully'));
    }

    // Store menu item (from edit page)
    public function menuItemStore(Request $request, Service $service)
    {
        $this->authorize('update', $service);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service->menuItems()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'sort_order' => $service->menuItems()->max('sort_order') + 1,
        ]);

        return redirect()->route('seller.services.edit', $service)
            ->with('success', translate('Menu item added'));
    }

    // Delete menu item
    public function menuItemDestroy(Service $service, ServiceMenuItem $menuItem)
    {
        $this->authorize('update', $service);
        abort_unless($menuItem->service_id === $service->id, 404);
        $menuItem->delete();
        return redirect()->route('seller.services.edit', $service)
            ->with('success', translate('Menu item deleted'));
    }
}

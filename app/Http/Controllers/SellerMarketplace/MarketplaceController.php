<?php

namespace App\Http\Controllers\SellerMarketplace;

use App\Http\Controllers\Controller;
use App\Models\SellerPackage;
use App\Models\SellerPackageCategory;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    /**
     * Show the seller marketplace landing page.
     */
    public function index(Request $request)
    {
        $tiers = collect();
        // Read raw param so we can allow special value 'all'
        $rawMarketplaceParam = $request->get('marketplace_category_id', null);
        // normalize empty string to null so links like ?marketplace_category_id= behave like no param
        if (is_string($rawMarketplaceParam) && trim($rawMarketplaceParam) === '') {
            $rawMarketplaceParam = null;
        }
        if ($rawMarketplaceParam === null) {
            // default to Indie (id=2) when no category specified
            $selectedMarketplaceCategoryId = 2;
        } elseif ($rawMarketplaceParam === 'all') {
            // explicit "all" requested
            $selectedMarketplaceCategoryId = null;
        } else {
            $selectedMarketplaceCategoryId = intval($rawMarketplaceParam);
        }

        if (class_exists(SellerPackageCategory::class)) {
            $categories = SellerPackageCategory::query()
                ->whereNull('parent_id')
                ->where('status', 1)
                ->orderBy('id')
                ->get();

            $tiers = $categories->map(function (SellerPackageCategory $category) {
                [$displayName, $iconLabel, $ctaLabel, $isFeatured] = $this->mapPresentationFromCategory($category);

                return [
                    'id' => $category->id,
                    'display_name' => $displayName,
                    'icon_label' => $iconLabel,
                    'description' => $category->details,
                    'cta_label' => $ctaLabel,
                    'is_featured' => $isFeatured,
                ];
            });
        }

        // Prepare pricing data hook:
        // - If a category is selected, load all packages for that category (ordered by price asc).
        // - If no category selected (user clicked Pricing in main nav), load up to two packages (basic + pro)
        //   for each top-level category so the pricing grid shows basic & pro per category.
        $pricingPackages = collect();
        if (class_exists(SellerPackage::class)) {
            if ($selectedMarketplaceCategoryId) {
                $packagesQuery = SellerPackage::with('subcategory')->where('status', 1);

                $selectedCat = SellerPackageCategory::find($selectedMarketplaceCategoryId);
                if ($selectedCat) {
                    $packagesQuery->where(function ($q) use ($selectedCat) {
                        $q->where('subcategory_id', $selectedCat->id)
                            ->orWhereHas('subcategory', function ($q2) use ($selectedCat) {
                                $q2->where('parent_id', $selectedCat->id);
                            });
                    });
                }

                // Order ascending by price so "Basic" (cheapest) appears first, then Pro, then Advanced.
                $pricingPackages = $packagesQuery->orderBy('price', 'asc')->get();
                // If selected category is not Free (id 1), ensure Free Starter package is shown first
                if ($selectedMarketplaceCategoryId != 1) {
                    $freeStarter = SellerPackage::whereHas('subcategory', function ($q) {
                        $q->where('parent_id', 1);
                    })->where('status', 1)->orderBy('price', 'asc')->first();

                    if ($freeStarter && !$pricingPackages->contains('id', $freeStarter->id)) {
                        $pricingPackages->prepend($freeStarter);
                    }
                }
            } else {
                // No category selected: load all active packages across categories, ordered by price.
                $pricingPackages = SellerPackage::with('subcategory')->where('status', 1)
                    ->orderBy('price', 'asc')
                    ->get();
            }
        }

        return view('seller_marketplace.marketplace', [
            'tiers' => $tiers,
            'selectedMarketplaceCategoryId' => $selectedMarketplaceCategoryId,
            'pricingPackages' => $pricingPackages,
            'rawMarketplaceParam' => $rawMarketplaceParam,
        ]);
    }

    /**
     * Map DB category into presentation-friendly name, icon label, CTA text and highlight flag.
     *
     * Keeping this mapping in the controller keeps the Blade view simple.
     *
     * @return array{0:string,1:string,2:string,3:bool}
     */
    protected function mapPresentationFromCategory(SellerPackageCategory $category): array
    {
        $displayName = $this->shortNameFromFullName($category->name);

        switch ($category->id) {
            case 1: // Free (Starter)
                $displayName = 'Free';
                $iconLabel = '🆓';
                $ctaLabel = 'Start Free';
                $featured = true;
                break;
            case 2: // Indie (Small Business Track)
                $displayName = 'Indie';
                $iconLabel = '🎨';
                $ctaLabel = 'Explore Indie';
                $featured = false;
                break;
            case 6: // Influencer (Creator & Growth Track)
                $displayName = 'Influencer';
                $iconLabel = '⭐';
                $ctaLabel = 'Explore Influencer';
                $featured = false;
                break;
            case 10: // Iconic (Professional Vendor Track) -> Brand Shop
                $displayName = 'Brand Shop';
                $iconLabel = '🏷️';
                $ctaLabel = 'Explore Brand Shop';
                $featured = false;
                break;
            case 14: // Celebrity / Enterprise (Top Tier Track)
                $displayName = 'Celebrity';
                $iconLabel = '🎤';
                $ctaLabel = 'Explore Celebrity';
                $featured = false;
                break;
            default:
                $iconLabel = '🛍️';
                $ctaLabel = 'Explore ' . $displayName;
                $featured = false;
                break;
        }

        return [$displayName, $iconLabel, $ctaLabel, $featured];
    }

    /**
     * Derive a shorter display name from the full category name.
     */
    protected function shortNameFromFullName(?string $name): string
    {
        if (!$name) {
            return '';
        }

        // Use the part before a bracket or dash
        $parts = preg_split('/[\(\-]/', $name, 2);
        return trim($parts[0] ?? $name);
    }
}



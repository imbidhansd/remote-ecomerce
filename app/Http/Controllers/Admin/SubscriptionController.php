<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\SellerPackagePayment;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SubscriptionsExport;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of sellers who purchased packages.
     */
    public function index(Request $request)
    {
        // Show only users who have purchased at least one seller package.
        $buyerUserIds = SellerPackagePayment::select('user_id')->distinct()->pluck('user_id')->filter()->all();

        $perpage = (int) $request->get('perpage', 15);
        $q = trim($request->get('q', ''));

        // Get shops for those buyers (only shops that exist). Apply optional search.
        if (empty($buyerUserIds)) {
            // empty paginator
            $shops = Shop::whereRaw('0 = 1')->paginate($perpage);
        } else {
            $shopsQuery = Shop::whereIn('user_id', $buyerUserIds)
                ->with(['user', 'seller_package'])
                ->orderByDesc('id');

            if (!empty($q)) {
                $shopsQuery->where(function ($query) use ($q) {
                    $query->whereHas('user', function ($q2) use ($q) {
                        $q2->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('user_type', 'like', "%{$q}%");
                    })
                    ->orWhereHas('seller_package', function ($q3) use ($q) {
                        $q3->where('services', 'like', "%{$q}%")
                            ->orWhere('price', 'like', "%{$q}%")
                            ->orWhere('commission_rate', 'like', "%{$q}%")
                            ->orWhere('duration', 'like', "%{$q}%");
                    })
                    ->orWhere('service_category', 'like', "%{$q}%")
                    ->orWhere('package_invalid_at', 'like', "%{$q}%")
                    ->orWhereExists(function ($ex) use ($q) {
                        $ex->select(DB::raw(1))
                            ->from('seller_package_payments')
                            ->whereColumn('seller_package_payments.user_id', 'shops.user_id')
                            ->where(function ($p) use ($q) {
                                $p->where('amount', 'like', "%{$q}%")
                                  ->orWhere('created_at', 'like', "%{$q}%");
                            });
                    });
                });
            }

            $shops = $shopsQuery->paginate($perpage)->appends(['perpage' => $perpage, 'q' => $q]);
        }

        $userIds = $buyerUserIds;

        // Load latest payment per user to avoid N+1 in the view
        $payments = [];
        if (!empty($userIds)) {
            $paymentsCollection = SellerPackagePayment::whereIn('user_id', $userIds)
                ->orderByDesc('created_at')
                ->get()
                ->unique('user_id')
                ->keyBy('user_id');
            $payments = $paymentsCollection;
        }

        // Total paid per user
        $totals = [];
        if (!empty($userIds)) {
            $totals = SellerPackagePayment::whereIn('user_id', $userIds)
                ->selectRaw('user_id, SUM(amount) as total_paid')
                ->groupBy('user_id')
                ->get()
                ->keyBy('user_id');
        }
        // Resolve service category names for shops (shop.service_category may be a name or id)
        $serviceNames = [];
        foreach ($shops as $shop) {
            $sc = $shop->service_category;
            $display = null;
            if (is_numeric($sc)) {
                $cat = ServiceCategory::find($sc);
                $display = $cat ? $cat->name : null;
            } else {
                // Try to match by name first
                $cat = ServiceCategory::where('name', $sc)->first();
                if ($cat) {
                    $display = $cat->name;
                } else {
                    $display = $sc;
                }
            }
            $serviceNames[$shop->id] = $display ?? '-';
        }

        return view('backend.subscriptions.index', compact('shops', 'payments', 'totals', 'serviceNames'));
    }

    /**
     * Show subscription detail for a single shop.
     */
    public function show($shopId)
    {
        $shop = Shop::with(['user', 'seller_package'])->findOrFail($shopId);

        // latest payment for this user
        $payment = SellerPackagePayment::where('user_id', $shop->user_id)
                    ->orderByDesc('created_at')
                    ->first();

        // resolve service category display
        $sc = $shop->service_category;
        if (is_numeric($sc)) {
            $cat = ServiceCategory::find($sc);
            $serviceName = $cat ? $cat->name : ($sc ?? '-');
        } else {
            $cat = ServiceCategory::where('name', $sc)->first();
            $serviceName = $cat ? $cat->name : ($sc ?? '-');
        }

        return view('backend.subscriptions.show', compact('shop', 'payment', 'serviceName'));
    }

    /**
     * Show invoice page for a subscription purchase.
     */
    public function invoice($shopId)
    {
        $shop = Shop::with(['user', 'seller_package'])->findOrFail($shopId);

        $payment = SellerPackagePayment::where('user_id', $shop->user_id)
                    ->orderByDesc('created_at')
                    ->first();

        // resolve service category display
        $sc = $shop->service_category;
        if (is_numeric($sc)) {
            $cat = ServiceCategory::find($sc);
            $serviceName = $cat ? $cat->name : ($sc ?? '-');
        } else {
            $cat = ServiceCategory::where('name', $sc)->first();
            $serviceName = $cat ? $cat->name : ($sc ?? '-');
        }

        // invoice number using payment id or shop id
        $invoiceNo = '#INV-' . now()->format('Y') . '-' . sprintf('%03d', $payment ? $payment->id : $shop->id);

        return view('backend.subscriptions.invoice', compact('shop', 'payment', 'serviceName', 'invoiceNo'));
    }

    /**
     * Export subscriptions list as CSV.
     */
    public function export(Request $request)
    {
        // build dataset identical to the table (only buyers)
        $buyerUserIds = SellerPackagePayment::select('user_id')->distinct()->pluck('user_id')->filter()->all();

        $q = trim($request->get('q', ''));

        if (empty($buyerUserIds)) {
            // empty CSV / Excel
            $rows = [];
        } else {
            $shopsQuery = Shop::whereIn('user_id', $buyerUserIds)
                ->with(['user', 'seller_package'])
                ->orderByDesc('id');

            if (!empty($q)) {
                $shopsQuery->where(function ($query) use ($q) {
                    $query->whereHas('user', function ($q2) use ($q) {
                        $q2->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('user_type', 'like', "%{$q}%");
                    })
                    ->orWhereHas('seller_package', function ($q3) use ($q) {
                        $q3->where('services', 'like', "%{$q}%")
                            ->orWhere('price', 'like', "%{$q}%")
                            ->orWhere('commission_rate', 'like', "%{$q}%")
                            ->orWhere('duration', 'like', "%{$q}%");
                    })
                    ->orWhere('service_category', 'like', "%{$q}%")
                    ->orWhere('package_invalid_at', 'like', "%{$q}%")
                    ->orWhereExists(function ($ex) use ($q) {
                        $ex->select(DB::raw(1))
                            ->from('seller_package_payments')
                            ->whereColumn('seller_package_payments.user_id', 'shops.user_id')
                            ->where(function ($p) use ($q) {
                                $p->where('amount', 'like', "%{$q}%")
                                  ->orWhere('created_at', 'like', "%{$q}%");
                            });
                    });
                });
            }

            $shops = $shopsQuery->get();

            $payments = SellerPackagePayment::whereIn('user_id', $buyerUserIds)
                ->orderByDesc('created_at')
                ->get()
                ->unique('user_id')
                ->keyBy('user_id');

            // totals
            $totals = SellerPackagePayment::whereIn('user_id', $buyerUserIds)
                ->selectRaw('user_id, SUM(amount) as total_paid')
                ->groupBy('user_id')
                ->get()
                ->keyBy('user_id');

            // resolve service names
            $serviceNames = [];
            foreach ($shops as $shop) {
                $sc = $shop->service_category;
                $display = null;
                if (is_numeric($sc)) {
                    $cat = ServiceCategory::find($sc);
                    $display = $cat ? $cat->name : null;
                } else {
                    $cat = ServiceCategory::where('name', $sc)->first();
                    $display = $cat ? $cat->name : $sc;
                }
                $serviceNames[$shop->id] = $display ?? '-';
            }

            $rows = [];
            foreach ($shops as $shop) {
                $payment = isset($payments[$shop->user_id]) ? $payments[$shop->user_id] : null;
                $total = isset($totals[$shop->user_id]) ? $totals[$shop->user_id]->total_paid : '';
                $packageName = optional(optional($shop->seller_package)->subcategory)->name ?? optional($shop->seller_package)->services ?? '-';
                $rows[] = [
                    'Subscriber' => optional($shop->user)->name ?? '-',
                    'Email' => optional($shop->user)->email ?? '-',
                    'Seller Type' => optional($shop->user)->user_type ?? '-',
                    'Package' => $packageName . "\nExpire - " . (optional($shop)->package_invalid_at ?? '-'),
                    'Service Category' => $serviceNames[$shop->id] ?? ($shop->service_category ?? '-'),
                    'Price' => single_price(optional($shop->seller_package)->price ?? 0),
                    'Duration' => optional($shop->seller_package)->duration ?? '-',
                    'Platform Commission' => (optional($shop->seller_package)->commission_rate ?? 0) . '%',
                    'Last Payment Amount' => $payment ? single_price($payment->amount) : '-',
                    'Last Payment Date' => $payment ? $payment->created_at->format('Y-m-d') : '-',
                    'Total Paid' => $total ? single_price($total) : '-',
                ];
            }
        }

        $format = $request->get('format', 'csv');
        $filename = 'subscriptions_' . now()->format('Ymd_His') . ($format === 'excel' ? '.xlsx' : '.csv');

        if ($format === 'excel') {
            return Excel::download(new SubscriptionsExport($rows), $filename);
        }

        // stream CSV
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            if (!empty($rows)) {
                fputcsv($handle, array_keys($rows[0]));
                foreach ($rows as $r) {
                    fputcsv($handle, array_values($r));
                }
            } else {
                fputcsv($handle, ['Subscriber','Email','Seller Type','Package','Service Category','Price','Duration (days)','Commission Rate','Package Expires At','Last Payment Amount','Last Payment Date','Total Paid']);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}



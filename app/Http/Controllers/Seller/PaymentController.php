<?php

namespace App\Http\Controllers\Seller;

use App\Models\Payment;
use App\Models\SellerPackage;
use App\Models\SellerPackagePayment;
use App\Models\Shop;
use Illuminate\Http\Request;
use Auth;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $payments = Payment::where('seller_id', Auth::user()->id)->paginate(9);
        return view('seller.payment_history', compact('payments'));
    }

    /**
     * Show payment create page (start payment for package)
     */
    /**
     * Show payment create page (start payment for package)
     */
    public function create(Request $request)
    {
        $packageId = $request->input('package_id');
        $package = null;
        if ($packageId) {
            $package = SellerPackage::find($packageId);
            session([
                'selected_store_package' => [
                    'id' => $package->id,
                    'price' => $package->price
                ]
            ]);
        }

        $payment_methods = array();
        foreach (get_activate_payment_methods() as $payment_method) {
            $payment_methods[] = [
                'key' => $payment_method->name,
                'label' => ucfirst(str_replace('_', ' ', $payment_method->name)),
                'img' => $payment_method->name . '.png'
            ];
        }

        return view('seller.payments.create', compact('package', 'payment_methods'));
    }

    /**
     * Handle place order / create payment and assign package to seller.
     */
    public function store(Request $request)
    {
        $request->validate([
            'terms' => 'accepted',
            'payment_method' => 'required|string',
        ], [
            'terms.accepted' => translate('You must accept the terms and conditions to proceed.'),
            'payment_method.required' => translate('Please select a payment method.'),
        ]);

        $user = Auth::user();

        $selected = session('selected_store_package');
        if (!$selected || empty($selected['id'])) {
            return redirect()->route('seller.shop.choose_plan')->with('error', translate('No package selected.'));
        }

        $package = SellerPackage::find($selected['id']);
        if (!$package) {
            return redirect()->route('seller.shop.choose_plan')->with('error', translate('Selected package not found.'));
        }

        // If amount is 0, process as free immediately
        $amount = isset($selected['price']) ? floatval($selected['price']) : ($package->price ?? 0);

        \Log::info('PaymentController::store - Start');
        \Log::info('Selected Package Session:', $selected ?? []);
        \Log::info('Found Package:', $package ? $package->toArray() : []);
        \Log::info('Calculated Amount:', ['amount' => $amount]);
        \Log::info('Payment Method:', ['method' => $request->payment_method]);

        if ($amount == 0) {
            \Log::info('Amount is 0. Processing as free.');
            seller_purchase_payment_done($user->id, $package->id, 'free', null);
            session()->forget(['selected_store_package', 'current_vendor_type', 'selected_service_category']);
            return redirect()->route('seller.dashboard')->with('success', translate('Package assigned successfully.'));
        }

        $payment_method = $request->payment_method;

        // Prepare session data for payment controllers
        $data = [];
        $data['seller_package_id'] = $package->id;
        $data['payment_method'] = $payment_method;
        $data['amount'] = $amount;

        $request->session()->put('payment_type', 'seller_package_payment');
        $request->session()->put('payment_data', $data);

        // Redirect to specific payment controller
        $decorator = 'App\\Http\\Controllers\\Payment\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', $payment_method))) . "Controller";
        if (class_exists($decorator)) {
            return (new $decorator)->pay($request);
        } else {
            // Fallback for manual/offline payments or unmatched controllers
            // Log warning?
            return redirect()->back()->with('error', translate('Unknown payment method selected.'));
        }
    }
}

<?php

namespace App\Http\Controllers;

/**
 * Wrapper so legacy/top-level route references to SellerPackageController
 * resolve to the API V2 Seller implementation.
 */
class SellerPackageController extends \App\Http\Controllers\Api\V2\Seller\SellerPackageController
{
    // Delegates to API V2 implementation

    public function purchase_payment_done($payment_data, $payment, $trx_id = null, $status = 'Paid')
    {
        seller_purchase_payment_done(auth()->user()->id, $payment_data['seller_package_id'], $payment_data['payment_method'], $payment, $trx_id, $status);

        \Session::forget('payment_data');
        \Session::forget('payment_type');

        flash(translate('Package payment successful'))->success();
        return redirect()->route('seller.dashboard');
    }
}

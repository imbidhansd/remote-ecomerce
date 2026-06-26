<?php

namespace App\Http\Controllers;

/**
 * Wrapper to satisfy routes that reference \App\Http\Controllers\SellerPackagePaymentController
 * Delegates to the API V2 Seller implementation when available.
 */
class SellerPackagePaymentController extends \App\Http\Controllers\Api\V2\Seller\SellerPackagePaymentController
{
    // Intentionally empty: delegation only
}

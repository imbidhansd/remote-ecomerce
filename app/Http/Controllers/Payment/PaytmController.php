<?php

namespace App\Http\Controllers\Payment;

/**
 * Wrapper so legacy references to Payment\PaytmController resolve to
 * the API V2 Paytm controller implementation.
 */
class PaytmController extends \App\Http\Controllers\Api\V2\PaytmController
{
    // Delegates to API V2 implementation
}

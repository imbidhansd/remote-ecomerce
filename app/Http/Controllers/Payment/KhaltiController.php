<?php

namespace App\Http\Controllers\Payment;

/**
 * Wrapper so top-level Payment\KhaltiController resolves to API V2 implementation.
 */
class KhaltiController extends \App\Http\Controllers\Api\V2\KhaltiController
{
}

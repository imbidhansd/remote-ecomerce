<?php

namespace App\Http\Controllers;

/**
 * Wrapper for DeliveryBoyController so route references resolve to
 * the API V2 implementation during route discovery.
 */
class DeliveryBoyController extends \App\Http\Controllers\Api\V2\DeliveryBoyController
{
}

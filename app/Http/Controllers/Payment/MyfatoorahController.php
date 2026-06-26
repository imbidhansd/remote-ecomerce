<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\MyFatoorahController as BaseMyFatoorahController;

class MyfatoorahController extends BaseMyFatoorahController
{
    // This wrapper exists so routes referencing
    // \App\Http\Controllers\Payment\MyfatoorahController
    // resolve to a concrete class. It inherits behavior from
    // the app-level MyFatoorahController.
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerRegistrationRequest;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use App\Models\BusinessSetting;
use Auth;
use Hash;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{

    public function __construct()
    {
        $this->middleware('user', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $shop = Auth::user()->shop;
        return view('seller.shop', compact('shop'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Auth::check()) {
            if ((Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'customer')) {
                flash(translate('Admin or Customer cannot be a seller'))->error();
                return back();
            }
            if (Auth::user()->isSellerLike()) {
                flash(translate('This user already a seller'))->error();
                return back();
            }
        } else {
            return view('auth.'.get_setting('authentication_layout_select').'.seller_registration');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SellerRegistrationRequest $request)
    {
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        // Map vendor_5 (Service Provider) to a distinct user_type while keeping vendor_type for UI branching
        if ($request->vendor === 'vendor_5') {
            $user->user_type = 'service_provider';
        } else {
            $user->user_type = 'seller';
        }
        $user->vendor_type = $request->vendor;
        $user->password = Hash::make($request->password);

        if ($user->save()) {
            // Debug: log saved user attributes to detect why id might be 0
            try {
                \Log::info('ShopController::store user saved', [
                    'user_id_after_save' => $user->id,
                    'user_attributes' => $user->getAttributes(),
                ]);

                // Try to fetch fresh record by email as a sanity check (some environments may not populate id)
                $freshUser = User::where('email', $user->email)->first();
                if ($freshUser) {
                    \Log::info('ShopController::store fresh user from DB', [
                        'fresh_user_id' => $freshUser->id,
                        'fresh_attributes' => $freshUser->getAttributes(),
                    ]);
                    // If fresh user has a valid id and our in-memory user id is empty/zero, use fresh user for following operations
                    if (empty($user->id) && !empty($freshUser->id)) {
                        $user = $freshUser;
                    }
                }
            } catch (\Throwable $th) {
                \Log::warning('ShopController::store debug logging failed: ' . $th->getMessage());
            }
            $shop = new Shop;
            $shop->user_id = $user->id;
            $shop->name = $request->shop_name;
            $shop->address = $request->address;
            $shop->vendor_type = $request->vendor;
            $shop->slug = preg_replace('/\s+/', '-', str_replace("/", " ", $request->shop_name));
            $shop->save();

            auth()->login($user, false);
            if (BusinessSetting::where('type', 'email_verification')->first()->value == 0) {
                $user->email_verified_at = date('Y-m-d H:m:s');
                $user->save();
            } else {
                try {
                    $user->notify(new EmailVerificationNotification());
                } catch (\Throwable $th) {
                    $shop->delete();
                    $user->delete();
                    flash(translate('Seller registration failed. Please try again later.'))->error();
                    return back();
                }
            }

            // remember vendor type in session immediately so subsequent flow can branch
            if (!empty($request->vendor)) {
                Session::put('current_vendor_type', $request->vendor);
            }

            flash(translate('Your Shop has been created successfully!'))->success();
            // Redirect new sellers to choose a store plan instead of dashboard
            return redirect()->route('seller.shop.choose_plan');
        }
        flash(translate('Sorry! Something went wrong.'))->error();
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}

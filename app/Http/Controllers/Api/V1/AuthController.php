<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Cart;
// use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Services\AuthkeyWhatsappService;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            // 'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            // 'user_name' => 'nullable|string|max:255',
            // 'status' => 'nullable|string|max:50',
            'mobile_no' => [
                'required',
                'string',
                'max:20',
                'unique:users',
                'regex:/^([6-9][0-9]{9})$/'
            ],
            'email' => 'required|email|unique:users',
            // 'alt_ph' => 'nullable|string|max:20',
            // 'education' => 'nullable|string|max:255',
            // 'address' => 'nullable|string',
            // 'city' => 'nullable|string|max:100',
            // 'state' => 'nullable|string|max:100',
            // 'country_id' => 'nullable|integer',
            // 'pincode' => 'nullable|string|max:20',
            // 'dob' => 'nullable|date',
            // 'skill' => 'nullable|string',
            // 'strength' => 'nullable|string',
            // 'hobbies' => 'nullable|string',
            // 'designation' => 'nullable|string|max:100',
            // 'department' => 'nullable|string|max:100',
            // 'alias_name' => 'nullable|string|max:255',
            // 'date_of_joining' => 'nullable|date',
            // 'corp_email' => 'nullable|email',
            // 'alt_email' => 'nullable|email',
            // 'shift' => 'nullable|string|max:50',
            // 'warning' => 'nullable|string',
            'password' => 'required|string|min:8',
            // 'wallet_balance' => 'nullable|numeric',
            // 'create_date' => 'nullable|date',
            // 'created_by' => 'nullable|integer',
            // 'last_modified_by' => 'nullable|integer',
            // 'last_modified_date' => 'nullable|date',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $lastCode = User::max('user_code');
        $number = $lastCode ? (int) substr($lastCode, 1) + 1 : 1;
        $userCode = 'U' . str_pad($number, 3, '0', STR_PAD_LEFT);


        // $data = $request->only([
        //     'first_name', 'middle_name', 'last_name', 'status',
        //     'mobile_no', 'email', 'alt_ph', 'education', 'address', 'city', 'state', 'country_id', 'pincode', 'dob',
        //     'skill', 'strength', 'hobbies', 'designation', 'department', 'alias_name', 'date_of_joining', 'corp_email', 'alt_email', 'shift', 'warning',
        //     'wallet_balance', 'create_date', 'created_by', 'last_modified_by', 'last_modified_date'
        // ]);
        $data = $request->only([
            'first_name',
            'last_name',
            'mobile_no',
            'email'
        ]);

        // Generate user_name automatically: first letter of first name + last name + number (if needed)
        $baseUserName = strtolower(substr($request->first_name, 0, 1) . $request->last_name);
        $baseUserName = preg_replace('/[^a-z0-9_]/', '', $baseUserName);
        $userName = $baseUserName;
        $i = 1;
        while (User::where('user_name', $userName)->exists()) {
            $userName = $baseUserName . $i;
            $i++;
        }
        $data['user_name'] = $userName;
        $data['user_code'] = $userCode;
        $data['password'] = Hash::make($request->password);


        $user = User::create($data);
        // Assign the 'User' role after registration (Spatie package)
        if (method_exists($user, 'syncRoles')) {
            if ($request->role) {
                $user->syncRoles([$request->role]);
            } else {
                $user->syncRoles(['User']);
            }
        }

        $token = $user->createToken('mobile-app')->plainTextToken;
        $roles = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : [];

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'user' => $user,
                'token' => $token,
                'roles' => $roles,
            ]
        ], 201);
    }

    /**
     * Login user
     */
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user || !Hash::check($request->password, $user->password)) {
    //         throw ValidationException::withMessages([
    //             'email' => ['The provided credentials are incorrect.'],
    //         ]);
    //     }

    //     // Restrict login for Super Admin role
    //     if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
    //         throw ValidationException::withMessages([
    //             'email' => ['Super Admins are not allowed to login via this API.'],
    //         ]);
    //     }

    //     $token = $user->createToken('mobile-app')->plainTextToken;

    //     // Get user roles (assuming Spatie or similar package)
    //     $roles = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : [];

    //     $userData = $user->toArray();
    //     $userData['country'] = \App\Models\Country::get_country_name($user->country_id ?? null);
    //     $userData['state'] = \App\Models\State::get_state_name($user->state ?? null);
    //     $userData['city'] = \App\Models\City::get_city_name($user->city ?? null);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Login successful',
    //         'data' => [
    //             'user' => $userData,
    //             'token' => $token,
    //             'roles' => $roles,
    //         ]
    //     ]);
    // }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Restrict login for Super Admin role
        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            throw ValidationException::withMessages([
                'email' => ['Super Admins are not allowed to login via this API.'],
            ]);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;

        // If a guest_user_id is provided, migrate wishlist and cart items from the guest id to this user
        if ($request->filled('guest_user_id')) {
            $guestId = $request->guest_user_id;

            Wishlist::where('user_id', $guestId)
                ->update(['user_id' => $user->id]);

            Cart::where('user_id', $guestId)
                ->update(['user_id' => $user->id]);
        }

        // Get user roles (assuming Spatie or similar package)
        $roles = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : [];

        $userData = $user->toArray();
        $userData['country'] = \App\Models\Country::get_country_name($user->country_id ?? null);
        $userData['state'] = \App\Models\State::get_state_name($user->state ?? null);
        $userData['city'] = \App\Models\City::get_city_name($user->city ?? null);

        // Create shared authentication cookie for cross-subdomain access
        $sharedCookie = cookie(
            config('services.shared_auth.cookie_name', 'subdomain_api_token'),
            $token,
            config('services.shared_auth.cookie_ttl', 43200),
            config('services.shared_auth.cookie_path', '/'),
            config('services.shared_auth.cookie_domain', '.astrorajumaharaj.com'),
            config('services.shared_auth.cookie_secure', true),
            false, // httpOnly - set to false so frontend can access if needed
            false, // raw
            config('services.shared_auth.cookie_same_site', 'none')
        );

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => $userData,
                'token' => $token,
                'roles' => $roles,
            ]
        ])->cookie($sharedCookie);
    }

    /**
     * Request OTP for login via WhatsApp.
     */
    public function requestOtp(Request $request, AuthkeyWhatsappService $whatsappService)
    {
        $data = $request->validate([
            'mobile_no' => 'required|string',
            'country_code' => 'nullable|string',
        ]);

        $user = User::where('mobile_no', $data['mobile_no'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found for provided mobile number.',
            ], 404);
        }

        // Restrict login for Super Admin role
        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Super Admins are not allowed to login via this API.',
            ], 403);
        }

       // $countryCode = $data['country_code'] ?? config('services.authkey.country_code', '91');
        $countryCode = '91';

        $otp = (string) random_int(1000, 9999);

        $cacheKey = sprintf('login_otp:%s:%s', $countryCode, $data['mobile_no']);
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        $sent = $whatsappService->sendOtp($countryCode, $data['mobile_no'], $otp);

        if (!$sent) {
            // Clean up OTP from cache if sending failed
            Cache::forget($cacheKey);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send OTP at the moment. Please try again later.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully via WhatsApp.',
        ]);
    }

    /**
     * Verify OTP and login user.
     */
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'mobile_no' => 'required|string',
            'otp' => 'required|string',
            'country_code' => 'nullable|string',
            // guest_user_id is optional and may be sent as a number or string from clients,
            // so we don't enforce a specific type here.
            'guest_user_id' => 'nullable',
        ]);

        // Use the same country code logic as in requestOtp so that
        // the cache key used for storing and verifying the OTP matches.
        // If you later need multi-country support, make sure both
        // requestOtp and verifyOtp use the same country_code source.
        $countryCode = '91';
        $cacheKey = sprintf('login_otp:%s:%s', $countryCode, $data['mobile_no']);

        $cachedOtp = Cache::get($cacheKey);

        if (!$cachedOtp || $cachedOtp !== $data['otp']) {
            throw ValidationException::withMessages([
                'otp' => ['The provided OTP is invalid or has expired.'],
            ]);
        }

        $user = User::where('mobile_no', $data['mobile_no'])->first();

        if (!$user) {
            Cache::forget($cacheKey);

            return response()->json([
                'success' => false,
                'message' => 'User not found for provided mobile number.',
            ], 404);
        }

        // Restrict login for Super Admin role
        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            Cache::forget($cacheKey);

            return response()->json([
                'success' => false,
                'message' => 'Super Admins are not allowed to login via this API.',
            ], 403);
        }

        // OTP is valid, consume it
        Cache::forget($cacheKey);

        $token = $user->createToken('mobile-app')->plainTextToken;

        // If a guest_user_id is provided, migrate wishlist and cart items from the guest id to this user
        if ($request->filled('guest_user_id')) {
            $guestId = $request->guest_user_id;

            Wishlist::where('user_id', $guestId)
                ->update(['user_id' => $user->id]);

            Cart::where('user_id', $guestId)
                ->update(['user_id' => $user->id]);
        }

        $roles = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : [];

        $userData = $user->toArray();
        $userData['country'] = \App\Models\Country::get_country_name($user->country_id ?? null);
        $userData['state'] = \App\Models\State::get_state_name($user->state ?? null);
        $userData['city'] = \App\Models\City::get_city_name($user->city ?? null);

        $sharedCookie = cookie(
            config('services.shared_auth.cookie_name', 'subdomain_api_token'),
            $token,
            config('services.shared_auth.cookie_ttl', 43200),
            config('services.shared_auth.cookie_path', '/'),
            config('services.shared_auth.cookie_domain', '.astrorajumaharaj.com'),
            config('services.shared_auth.cookie_secure', true),
            false,
            false,
            config('services.shared_auth.cookie_same_site', 'none')
        );

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => $userData,
                'token' => $token,
                'roles' => $roles,
            ]
        ])->cookie($sharedCookie);
    }


/**
     * Resend OTP for login via WhatsApp.
     */
    public function resendOtp(Request $request, AuthkeyWhatsappService $whatsappService)
    {
        $data = $request->validate([
            'mobile_no' => 'required|string',
            'country_code' => 'nullable|string',
        ]);

        $user = User::where('mobile_no', $data['mobile_no'])->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found for provided mobile number.',
            ], 404);
        }

        // Restrict login for Super Admin role
        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Super Admins are not allowed to login via this API.',
            ], 403);
        }

        $countryCode = $data['country_code'] ?? config('services.authkey.country_code', '91');
        $otp = (string) random_int(1000, 9999);
        $cacheKey = sprintf('login_otp:%s:%s', $countryCode, $data['mobile_no']);
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        $sent = $whatsappService->sendOtp($countryCode, $data['mobile_no'], $otp);
        if (!$sent) {
            Cache::forget($cacheKey);
            return response()->json([
                'success' => false,
                'message' => 'Unable to resend OTP at the moment. Please try again later.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP resent successfully via WhatsApp.',
        ]);
    }


    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }

    /**
     * Update user profile
     */
    // public function updateProfile(Request $request)
    // {
    //     $request->validate([
    //         'first_name' => 'sometimes|string|max:255',
    //         'last_name' => 'sometimes|string|max:255',
    //         'phone' => 'nullable|string|max:20',
    //         'address' => 'nullable|string',
    //     ]);

    //     $user = $request->user();
    //     $user->update($request->only(['first_name', 'last_name', 'phone', 'address']));

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Profile updated successfully',
    //         'data' => $user
    //     ]);
    // }
    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'email'      => 'required|email|unique:users,email,' . auth()->id() . ',id',
            'mobile_no'  => 'required|string|max:15',
            'alt_ph'     => 'nullable|string|max:15',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:100',
            'state'      => 'nullable|string|max:100',
            'country_id' => 'required|integer|exists:countries,id',
            'pincode'    => 'nullable|string|max:10',
        ]);



        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 401);
        }
        $user->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Profile updated successfully',
            'data'    => $user
        ]);
    }
    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }

    public function get_roles()
    {
        $roles = Role::whereNotIn('name', ['admin', 'super admin'])->get();
        return response()->json(['status' => true, 'roles' => $roles]);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
// use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

use Illuminate\Support\Facades\Validator;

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
            'mobile_no' => 'required|string|max:20',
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
            if($request->role){
                $user->syncRoles([$request->role]);
            }else{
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
        return response()->json(['status'=>true, 'roles'=>$roles]);
    }
}

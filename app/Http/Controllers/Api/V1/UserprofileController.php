<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserProfileController extends Controller
{
    /**
     * Get the authenticated user's profile.
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        return response()->json($user);
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'email'      => 'required|email|unique:users,email,' . auth()->id(),
            'mobile_no'  => 'required|string|max:15',
            'alt_ph'     => 'nullable|string|max:15',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:100',
            'state'      => 'nullable|string|max:100',
            'country_id' => 'required|integer|exists:countries,id',
            'pincode'    => 'nullable|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'mobile_no'  => $request->mobile_no,
            'alt_ph'     => $request->alt_ph,
            'address'    => $request->address,
            'city'       => $request->city,
            'state'      => $request->state,
            'country_id' => $request->country_id,
            'pincode'    => $request->pincode,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Profile updated successfully',
            'data'    => $user
        ]);
    }
    // public function update(Request $request)
    // {
    //     $user = Auth::user();
    //     if (!$user) {
    //         return response()->json(['error' => 'Unauthenticated'], 401);
    //     }
    //     $data = $request->only([
    //         'first_name', 'last_name', 'alias_name', 'dob', 'education', 'skill', 'hobbies',
    //         'email', 'corp_email', 'mobile_no', 'alt_ph', 'address', 'city', 'state', 'country_id', 'pincode',
    //         'department', 'designation', 'date_of_joining', 'shift', 'strength', 'warning', 'status'
    //     ]);
    //     $user->update($data);
    //     return response()->json($user);
   // }
}

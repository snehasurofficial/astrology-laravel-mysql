<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\AddressBook;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (! $token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
        $user = User::where('email', $request->email)->first();

        return response()->json([
            'status' => true,
            'token' => $token,
            'type' => 'bearer',
            'user' => $user,
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ]);
    }

    public function profile()
    {
        return response()->json(Auth::guard('api')->user());
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'token' => Auth::guard('api')->refresh()
        ]);
    }

    public function addressSave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'last_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10|regex:/^[6789]/',
            'state' => 'required|exists:states,id',
            'city' => 'nullable|exists:cities,id',
            'pincode' => 'required|digits:6',
            'address' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'type' => 'nullable|in:home,office,others',
        ],[
            'pincode.digits' => 'The pincode must be exactly 6 digits.',
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>false,'message'=>$validator->errors()->all()]);
        }

        $findExistAddress = AddressBook::where('user_id',Auth::id())->first();
        if($findExistAddress){
            $findExistAddress->is_default = 0;
            $findExistAddress->update();
        }

        $address = new AddressBook();
        $address->user_id = Auth::id();
        $address->shipping_first_name = $address->billing_first_name = $request->first_name;
        $address->shipping_last_name = $address->billing_last_name = $request->last_name;
        $address->shipping_email = $address->billing_email = $request->email;
        $address->shipping_phone_number = $address->billing_phone_number = $request->phone;
        $address->shipping_address = $address->billing_address = $request->address;
        $address->shipping_country = $address->billing_country = 101;
        $address->shipping_state = $address->billing_state = $request->state;
        $address->shipping_city = $address->billing_city = $request->city;
        $address->shipping_zip_code = $address->billing_zip_code = $request->pincode;
        $address->landmark = $request->landmark;
        $address->type = $request->type;
        // $address->is_default = 1;
        if($address->save()){
            return response()->json(['status'=>true,'address'=>$address,'message'=>'Address Save Successfully.']);
        }else{

            return response()->json(['status'=>false,'message'=>'Address Not Saved']);
        }
    }

     public function addressGet(Request $request)
    {
        $address = AddressBook::with(['shippingCountry','shippingState','shippingCity'])->where('user_id',Auth::id())->get();
        return response()->json(['status'=>true,'address'=>$address,'message'=>'Address Get Successfully.']);
    }

    public function user_update_address(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'last_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10|regex:/^[6789]/',
            'state' => 'required|exists:states,id',
            'city' => 'nullable|exists:cities,id',
            'pincode' => 'required|digits:6',
            'address' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'type' => 'nullable|in:home,office,others',
            'address_id'=> 'required',
        ],[
            'pincode.digits' => 'The pincode must be exactly 6 digits.',
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>false,'message'=>$validator->errors()->all()]);
        }

        $address = AddressBook::find($request->address_id);
        $address->user_id = Auth::id();
        $address->shipping_first_name = $address->billing_first_name = $request->first_name;
        $address->shipping_last_name = $address->billing_last_name = $request->last_name;
        $address->shipping_email = $address->billing_email = $request->email;
        $address->shipping_phone_number = $address->billing_phone_number = $request->phone;
        $address->shipping_address = $address->billing_address = $request->address;
        $address->shipping_country = $address->billing_country = 101;
        $address->shipping_state = $address->billing_state = $request->state;
        $address->shipping_city = $address->billing_city = $request->city;
        $address->shipping_zip_code = $address->billing_zip_code = $request->pincode;
        $address->landmark = $request->landmark;
        $address->type = $request->type;
        $address->save();
        if($address){
            return response()->json(['status'=>true,'address'=>$address,'message'=>'Address Updated Successfully.']);
        }else{
            return response()->json(['status'=>false,'message'=>'Address not updated']);
        }
    }

    public function delete_address(Request $request)
    {
        $AddressBook = AddressBook::findOrFail($request->address_id);
        if($AddressBook){
            $AddressBook->delete();
            return response()->json(['status'=>true,'message'=>'Address Deleted Successfully.']);
        }else{
            return response()->json(['status'=>false,'message'=>'Not Found any Address.']);
        }
    }

    public function address_is_default(Request $request)
    {
        $findExistAddress = AddressBook::where('user_id',Auth::id())->get();
        if($findExistAddress){
            foreach ($findExistAddress as $address) {
                $address->is_default = 0;
                $address->save();
            }
        }

        $AddressBook = AddressBook::findOrFail($request->address_id);
        if($AddressBook){
            $AddressBook->is_default = 1;
            $AddressBook->save();
            return response()->json(['status'=>true,'message'=>'Address Default Set Successfully.']);
        }else{
            return response()->json(['status'=>false,'message'=>'Not Found any Address.']);
        }
    }

    public function address_view(Request $request)
    {
        $AddressBook = AddressBook::findOrFail($request->address_id);
        if($AddressBook){
            return response()->json(['status'=>true,'AddressBook'=>$AddressBook,'message'=>'Address Get Successfully.']);
        }else{
            return response()->json(['status'=>false,'message'=>'Not Found any Address.']);
        }
    }
}

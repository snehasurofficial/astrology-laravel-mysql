<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Astrologer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AstrologerApiController extends Controller
{
    public function store(Request $request)
    {
        $rules = [
            // Step 1: Basic Information
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'mobile_no' => ['required', 'digits:10'],
            'password' => ['required', 'min:8'],
            'is_active' => ['boolean'],

            // Step 2: Professional Details
            'experience' => ['nullable', 'integer', 'min:0'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['required', 'integer', 'in:15,30,60'],
            'languages' => ['required', 'array', 'min:1'],
            'languages.*' => ['exists:languages,id'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['exists:skills,id'],
            'education' => ['nullable', 'array'],
            'education.*.degree' => ['nullable', 'string', 'max:255'],
            'education.*.institution' => ['nullable', 'string', 'max:255'],
            'education.*.year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'education.*.document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            // Step 3: KYC Documents
            'kyc_status' => ['required', 'in:pending,approved,rejected'],
            'online_status' => ['required', 'in:offline,online'],
            'aadhar_number' => ['nullable', 'digits:12'],
            'pan_number' => ['nullable', 'string', 'max:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'aadhar_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'pan_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photo' => ['nullable', 'image', 'max:5120'],

            // Step 4: Availability
            'availabilities' => ['nullable', 'array'],
            'availabilities.*.day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'availabilities.*.slots' => ['nullable', 'array'],
            'availabilities.*.slots.*.from' => ['required', 'date_format:H:i'],
            'availabilities.*.slots.*.to' => ['required', 'date_format:H:i', 'after:availabilities.*.slots.*.from'],
        ];

        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            // Create User
            $user = User::create([
                'user_code' => 'AST' . now()->timestamp,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
                'password' => Hash::make($request->password),
                'status' => 'Y',
            ]);

            // Assign Astrologer Role (create if doesn't exist)
            try {
                $user->assignRole('Astrologer');
            } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
                $role = \Spatie\Permission\Models\Role::create(['name' => 'Astrologer']);
                $user->assignRole($role);
            }

            // Prepare education data
            $educationData = [];
            if ($request->has('education')) {
                foreach ($request->input('education') as $i => $edu) {
                    if (!empty($edu['degree']) || !empty($edu['institution'])) {
                        $educationData[] = [
                            'degree' => $edu['degree'] ?? null,
                            'institution' => $edu['institution'] ?? null,
                            'year' => $edu['year'] ?? null,
                        ];
                    }
                }
            }

            // Create Astrologer
            $astrologer = Astrologer::create([
                'user_id' => $user->id,
                'name' => trim($request->first_name . ' ' . $request->last_name),
                'experience' => $request->experience,
                'duration' => $request->duration,
                'rate' => $request->rate,
                'kyc_status' => $request->kyc_status,
                'online_status' => $request->online_status,
                'is_active' => $request->is_active ?? true,
                'aadhar_number' => $request->aadhar_number,
                'pan_number' => $request->pan_number,
                'education' => $educationData,
            ]);

            // Upload files using Spatie Media Library
            if ($request->hasFile('photo')) {
                $astrologer->addMedia($request->file('photo')->getRealPath())
                    ->usingFileName($request->file('photo')->getClientOriginalName())
                    ->toMediaCollection('photo');
            }
            if ($request->hasFile('aadhar_document')) {
                $astrologer->addMedia($request->file('aadhar_document')->getRealPath())
                    ->usingFileName($request->file('aadhar_document')->getClientOriginalName())
                    ->toMediaCollection('aadhar_document');
            }
            if ($request->hasFile('pan_document')) {
                $astrologer->addMedia($request->file('pan_document')->getRealPath())
                    ->usingFileName($request->file('pan_document')->getClientOriginalName())
                    ->toMediaCollection('pan_document');
            }
            // Upload education documents
            if ($request->has('education')) {
                foreach ($request->input('education') as $i => $edu) {
                    if ($request->hasFile("education.$i.document")) {
                        $astrologer->addMedia($request->file("education.$i.document")->getRealPath())
                            ->usingFileName($request->file("education.$i.document")->getClientOriginalName())
                            ->toMediaCollection('education_documents');
                    }
                }
            }

            // Attach Languages
            if ($request->has('languages')) {
                $astrologer->languages()->attach($request->input('languages'));
            }
            // Attach Skills
            if ($request->has('skills')) {
                $astrologer->skills()->attach($request->input('skills'));
            }
            // Save Availabilities
            if ($request->has('availabilities')) {
                foreach ($request->input('availabilities') as $row) {
                    if (!empty($row['day']) && !empty($row['slots'])) {
                        foreach ($row['slots'] as $slot) {
                            $astrologer->availabilities()->create([
                                'day' => $row['day'],
                                'from_time' => $slot['from'],
                                'to_time' => $slot['to'],
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Astrologer created successfully!',
                'astrologer' => $astrologer->load(['languages', 'skills', 'availabilities']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Astrologer API creation failed: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create astrologer: ' . $e->getMessage(),
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Astrologer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AstrologerApiController extends Controller
{
    public function filter(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'expertise' => ['nullable'],
            'expertise.*' => ['string', 'max:255'],
            'languages' => ['nullable'],
            'languages.*' => ['string', 'max:255'],
            'rating' => ['nullable'],
            'rating.*' => ['string', 'max:255'],
            'experience' => ['nullable'],
            'experience.*' => ['string', 'max:255'],
            'price' => ['nullable'],
            'price.*' => ['string', 'max:255'],
            'min_rate' => ['nullable', 'numeric', 'min:0'],
            'max_rate' => ['nullable', 'numeric', 'min:0'],
            'min_experience' => ['nullable', 'integer', 'min:0'],
            'max_experience' => ['nullable', 'integer', 'min:0'],
            'sort_by' => ['nullable', Rule::in(['rating', 'rate', 'experience', 'name', 'created_at'])],
            'sort_order' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $expertise = $this->normalizeFilterValues($request->input('expertise', []));
        $languages = $this->normalizeFilterValues($request->input('languages', []));
        $ratingFilters = $this->normalizeFilterValues($request->input('rating', []));
        $experienceFilters = $this->normalizeFilterValues($request->input('experience', []));
        $priceFilters = $this->normalizeFilterValues($request->input('price', []));
        $sortBy = $validated['sort_by'] ?? 'rating';
        $sortOrder = $validated['sort_order'] ?? 'desc';
        $perPage = $validated['per_page'] ?? 15;

        $reviewStats = DB::table('reviews')
            ->select(
                'reviewable_id',
                DB::raw('ROUND(AVG(rating), 1) as average_rating'),
                DB::raw('COUNT(*) as reviews_count')
            )
            ->where('reviewable_type', Astrologer::class)
            ->where('status', 'approved')
            ->groupBy('reviewable_id');

        $query = Astrologer::query()
            ->leftJoinSub($reviewStats, 'review_stats', function ($join) {
                $join->on('review_stats.reviewable_id', '=', 'astrologers.id');
            })
            ->select('astrologers.*')
            ->selectRaw('COALESCE(review_stats.average_rating, 0) as rating')
            ->selectRaw('COALESCE(review_stats.reviews_count, 0) as reviews_count')
            ->with(['skills:id,name', 'languages:id,name'])
            ->where('astrologers.is_active', true);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('astrologers.name', 'like', "%{$search}%")
                    ->orWhereHas('skills', function (Builder $skillQuery) use ($search) {
                        $skillQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('languages', function (Builder $languageQuery) use ($search) {
                        $languageQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($expertise !== []) {
            $query->whereHas('skills', function (Builder $skillQuery) use ($expertise) {
                $skillQuery->whereIn('name', $expertise);
            });
        }

        if ($languages !== []) {
            $query->whereHas('languages', function (Builder $languageQuery) use ($languages) {
                $languageQuery->whereIn('name', $languages);
            });
        }

        $minimumRating = $this->resolveMinimumRating($ratingFilters);
        if ($minimumRating !== null) {
            $query->having('rating', '>=', $minimumRating);
        }

        $query->when(
            $experienceFilters !== [] || isset($validated['min_experience']) || isset($validated['max_experience']),
            function (Builder $builder) use ($experienceFilters, $validated) {
                $builder->where(function (Builder $experienceQuery) use ($experienceFilters, $validated) {
                    foreach ($experienceFilters as $experienceFilter) {
                        match ($experienceFilter) {
                            '1-3 Years' => $experienceQuery->orWhereBetween('astrologers.experience', [1, 3]),
                            '5+ Years' => $experienceQuery->orWhere('astrologers.experience', '>=', 5),
                            default => null,
                        };
                    }

                    if (isset($validated['min_experience']) || isset($validated['max_experience'])) {
                        $minExperience = $validated['min_experience'] ?? 0;
                        $maxExperience = $validated['max_experience'] ?? PHP_INT_MAX;
                        $experienceQuery->orWhereBetween('astrologers.experience', [$minExperience, $maxExperience]);
                    }
                });
            }
        );

        $query->when(
            $priceFilters !== [] || isset($validated['min_rate']) || isset($validated['max_rate']),
            function (Builder $builder) use ($priceFilters, $validated) {
                $builder->where(function (Builder $priceQuery) use ($priceFilters, $validated) {
                    foreach ($priceFilters as $priceFilter) {
                        match ($priceFilter) {
                            'Below 10' => $priceQuery->orWhere('astrologers.rate', '<', 10),
                            '10-30' => $priceQuery->orWhereBetween('astrologers.rate', [10, 30]),
                            default => null,
                        };
                    }

                    if (isset($validated['min_rate']) || isset($validated['max_rate'])) {
                        $minRate = $validated['min_rate'] ?? 0;
                        $maxRate = $validated['max_rate'] ?? 999999;
                        $priceQuery->orWhereBetween('astrologers.rate', [$minRate, $maxRate]);
                    }
                });
            }
        );

        match ($sortBy) {
            'rate', 'experience', 'name', 'created_at' => $query->orderBy('astrologers.' . $sortBy, $sortOrder),
            default => $query->orderBy('rating', $sortOrder),
        };

        if ($sortBy !== 'rating') {
            $query->orderByDesc('rating');
        }

        $query->orderByDesc('reviews_count')->orderBy('astrologers.name');

        $astrologers = $query->paginate($perPage)->through(function (Astrologer $astrologer) {
            return [
                'id' => $astrologer->id,
                'name' => $astrologer->name,
                'rate' => $astrologer->rate,
                'duration' => $astrologer->duration,
                'image_url' => method_exists($astrologer, 'getFirstMediaUrl') ? $astrologer->getFirstMediaUrl('photo') : null,
                'experience' => $astrologer->experience,
                'rating' => (float) $astrologer->rating,
                'reviews_count' => (int) $astrologer->reviews_count,
                'skills' => $astrologer->skills->pluck('name')->values(),
                'languages' => $astrologer->languages->pluck('name')->values(),
                'online_status' => $astrologer->online_status,
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Astrologers fetched successfully.',
            'data' => $astrologers->items(),
            'meta' => [
                'current_page' => $astrologers->currentPage(),
                'last_page' => $astrologers->lastPage(),
                'per_page' => $astrologers->perPage(),
                'total' => $astrologers->total(),
            ],
            'applied_filters' => [
                'search' => $search,
                'expertise' => $expertise,
                'languages' => $languages,
                'rating' => $ratingFilters,
                'experience' => $experienceFilters,
                'price' => $priceFilters,
                'min_rate' => $validated['min_rate'] ?? null,
                'max_rate' => $validated['max_rate'] ?? null,
                'min_experience' => $validated['min_experience'] ?? null,
                'max_experience' => $validated['max_experience'] ?? null,
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder,
            ],
        ]);
    }

    public function store(Request $request)
    {
        \Log::info('Astrologer registration: store() called', ['request' => $request->all(), 'files' => $request->allFiles()]);
        $rules = [
            // Step 1: Basic Information
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'short_intro' => ['nullable', 'string', 'max:255'],
            'details_bio' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'state_id' => ['nullable', 'integer', 'exists:states,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'consultation_mode' => ['nullable', 'string', 'max:255'],
            'ac_holder_name' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'ac_number' => ['nullable', 'string', 'max:50'],
            'ifsc_code' => ['nullable', 'string', 'max:20'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'upi_id' => ['nullable', 'string', 'max:255'],
            'applicant_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'mobile_no' => ['required', 'digits:10'],
            'password' => ['required', 'min:8'],
           // 'is_active' => ['boolean'],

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
           // 'kyc_status' => ['required', 'in:pending,approved,rejected'],
            //'online_status' => ['required', 'in:offline,online'],
            'aadhar_number' => ['nullable', 'digits:12'],
            'pan_number' => ['nullable', 'string', 'max:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'aadhar_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'pan_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photo' => ['nullable', 'image', 'max:5120'],
          // 'signature' => ['nullable', 'image', 'max:2048'],

            // Step 4: Availability
            'availabilities' => ['nullable', 'array'],
            'availabilities.*.day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'availabilities.*.slots' => ['nullable', 'array'],
            'availabilities.*.slots.*.from' => ['required', 'date_format:H:i'],
            'availabilities.*.slots.*.to' => ['required', 'date_format:H:i', 'after:availabilities.*.slots.*.from'],
        ];

        try {
            $validated = $request->validate($rules);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed in AstrologerApiController@store', [
                'errors' => $e->errors(),
                'input' => $request->all(),
                'files' => $request->allFiles(),
            ]);
            throw $e;
        }

        DB::beginTransaction();
        \Log::info('Astrologer registration: Transaction started', ['validated' => $validated]);
        try {
            // Create User
            \Log::info('Astrologer registration: Creating user', [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
            ]);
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
                \Log::warning('Astrologer role did not exist, creating new role.');
                $role = \Spatie\Permission\Models\Role::create(['name' => 'Astrologer']);
                $user->assignRole($role);
            }

            // Prepare education data
            $educationData = [];
            if ($request->has('education')) {
                foreach ($request->input('education') as $i => $edu) {
                    \Log::info('Astrologer registration: Education entry', [
                        'index' => $i,
                        'edu' => $edu,
                        'has_document' => $request->hasFile("education.$i.document"),
                    ]);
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
            \Log::info('Astrologer registration: Creating astrologer', [
                'user_id' => $user->id,
                'first_name' => $request->first_name,
                'education' => $educationData,
            ]);
            // Generate slug from display_name or name
            $baseSlug = \Str::slug($request->display_name ?: trim($request->first_name . ' ' . $request->last_name));
            $slug = $baseSlug;
            $counter = 1;
            while (Astrologer::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $astrologer = Astrologer::create([
                'user_id' => $user->id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'display_name' => $request->display_name,
                'slug' => $slug,
                'name' => trim($request->first_name . ' ' . $request->last_name),
                'short_intro' => $request->short_intro,
                'details_bio' => $request->details_bio,
                'address' => $request->address,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'pin_code' => $request->pin_code,
                'consultation_mode' => $request->consultation_mode,
                'ac_holder_name' => $request->ac_holder_name,
                'bank_name' => $request->bank_name,
                'ac_number' => $request->ac_number,
                'ifsc_code' => $request->ifsc_code,
                'branch_name' => $request->branch_name,
                'upi_id' => $request->upi_id,
                'applicant_name' => $request->applicant_name,
                'experience' => $request->experience,
                'duration' => $request->duration,
                'rate' => $request->rate,
                'kyc_status' => 'pending',
                'online_status' => 'offline',
                'is_active' => false,
                'aadhar_number' => $request->aadhar_number,
                'pan_number' => $request->pan_number,
                'education' => $educationData,
            ]);
            // Upload signature using Spatie Media Library
            // Handle base64 signature image
            if ($request->filled('astrologer_signature_image')) {
                $base64Image = $request->input('astrologer_signature_image');
                $imageData = null;
                $fileName = 'signature_' . uniqid() . '.png';
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                    $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                    $fileExt = strtolower($type[1]);
                    $fileName = 'signature_' . uniqid() . '.' . $fileExt;
                } else {
                    $fileExt = 'png';
                }
                $imageData = base64_decode($base64Image);
                if ($imageData === false) {
                    \Log::error('Astrologer registration: Invalid base64 signature image');
                } else {
                    $tmpFilePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $fileName;
                    file_put_contents($tmpFilePath, $imageData);
                    \Log::info('Astrologer registration: Uploading signature from base64', ['file' => $fileName]);
                    $astrologer->addMedia($tmpFilePath)
                        ->usingFileName($fileName)
                        ->toMediaCollection('signature');
                    // Optionally delete temp file
                    @unlink($tmpFilePath);
                }
            } else if ($request->hasFile('signature')) {
                \Log::info('Astrologer registration: Uploading signature', ['file' => $request->file('signature')->getClientOriginalName()]);
                $astrologer->addMedia($request->file('signature')->getRealPath())
                    ->usingFileName($request->file('signature')->getClientOriginalName())
                    ->toMediaCollection('signature');
            }

            // Upload files using Spatie Media Library
            if ($request->hasFile('photo')) {
                \Log::info('Astrologer registration: Uploading photo', ['file' => $request->file('photo')->getClientOriginalName()]);
                $astrologer->addMedia($request->file('photo')->getRealPath())
                    ->usingFileName($request->file('photo')->getClientOriginalName())
                    ->toMediaCollection('photo');
            }
            if ($request->hasFile('aadhar_document')) {
                \Log::info('Astrologer registration: Uploading aadhar_document', ['file' => $request->file('aadhar_document')->getClientOriginalName()]);
                $astrologer->addMedia($request->file('aadhar_document')->getRealPath())
                    ->usingFileName($request->file('aadhar_document')->getClientOriginalName())
                    ->toMediaCollection('aadhar_document');
            }
            if ($request->hasFile('pan_document')) {
                \Log::info('Astrologer registration: Uploading pan_document', ['file' => $request->file('pan_document')->getClientOriginalName()]);
                $astrologer->addMedia($request->file('pan_document')->getRealPath())
                    ->usingFileName($request->file('pan_document')->getClientOriginalName())
                    ->toMediaCollection('pan_document');
            }
            // Upload education documents
            if ($request->has('education')) {
                foreach ($request->input('education') as $i => $edu) {
                    if ($request->hasFile("education.$i.document")) {
                        \Log::info('Astrologer registration: Uploading education document', [
                            'index' => $i,
                            'file' => $request->file("education.$i.document")->getClientOriginalName(),
                        ]);
                        $astrologer->addMedia($request->file("education.$i.document")->getRealPath())
                            ->usingFileName($request->file("education.$i.document")->getClientOriginalName())
                            ->toMediaCollection('education_documents');
                    } else {
                        \Log::info('Astrologer registration: No education document file found', [
                            'index' => $i,
                            'has_file' => $request->hasFile("education.$i.document"),
                        ]);
                    }
                }
            }

            // Attach Languages
            if ($request->has('languages')) {
                $languages = collect($request->input('languages'))->flatten()->filter()->unique()->values()->all();
                \Log::info('Astrologer registration: Attaching languages', ['languages' => $languages]);
                $astrologer->languages()->attach($languages);
            }
            // Attach Skills
            if ($request->has('skills')) {
                $skills = collect($request->input('skills'))->flatten()->filter()->unique()->values()->all();
                \Log::info('Astrologer registration: Attaching skills', ['skills' => $skills]);
                $astrologer->skills()->attach($skills);
            }
            // Save Availabilities
            if ($request->has('availabilities')) {
                foreach ($request->input('availabilities') as $row) {
                    if (!empty($row['day']) && !empty($row['slots'])) {
                        foreach ($row['slots'] as $slot) {
                            \Log::info('Astrologer registration: Creating availability', [
                                'day' => $row['day'],
                                'from' => $slot['from'],
                                'to' => $slot['to'],
                            ]);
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
            \Log::info('Astrologer registration: Transaction committed', ['astrologer_id' => $astrologer->id]);
            return response()->json([
                'success' => true,
                'message' => 'Astrologer created successfully!',
                'astrologer' => $astrologer->load(['languages', 'skills', 'availabilities']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Astrologer API creation failed: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
                'files' => $request->allFiles(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create astrologer: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function normalizeFilterValues(mixed $value): array
    {
        if (is_string($value)) {
            $value = explode(',', $value);
        }

        if (!is_array($value)) {
            return [];
        }

        return collect($value)
            ->map(fn ($item) => is_string($item) ? trim($item) : $item)
            ->filter(fn ($item) => filled($item))
            ->unique()
            ->values()
            ->all();
    }

    private function resolveMinimumRating(array $ratings): ?int
    {
        if ($ratings === []) {
            return null;
        }

        $thresholds = collect($ratings)
            ->map(function ($rating) {
                if (is_numeric($rating)) {
                    return (int) $rating;
                }

                return match ($rating) {
                    '5 Star', '5 Stars', '5' => 5,
                    '4 Star', '4 Star & Above', '4 Stars', '4' => 4,
                    default => null,
                };
            })
            ->filter(fn ($value) => $value !== null)
            ->values();

        if ($thresholds->isEmpty()) {
            return null;
        }

        return $thresholds->min();
    }
}

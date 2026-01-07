<?php

namespace App\Livewire\EnrollmentManagement;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Traits\WithWalletPayment;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateEnrollment extends Component
{
    use WithWalletPayment;

    public $user_id = '';
    public $course_id = '';
    public $status = 'active';
    public $purchased_at;
    public $payment_method = 'manual';
    public $coursePrice = 0;

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'course_id' => 'required|exists:courses,id',
        'status' => 'required|in:active,completed,suspended',
        'purchased_at' => 'nullable|date',
        'payment_method' => 'required|in:manual,upi,card,cod,wallet',
    ];

    public function mount()
    {
        $this->purchased_at = now()->format('Y-m-d\TH:i');
        $this->initializeWalletPayment();
    }

    public function updatedUserId()
    {
        if ($this->user_id) {
            $user = User::find($this->user_id);
            if ($user) {
                $this->walletBalance = $user->wallet_balance ?? 0;
            }
        }
    }

    public function updatedCourseId()
    {
        if ($this->course_id) {
            $course = Course::find($this->course_id);
            if ($course) {
                $this->coursePrice = $course->price ?? 0;
            }
        }
    }

    public function save()
    {
        $this->validate();

        // Check if enrollment already exists
        $existingEnrollment = Enrollment::where('user_id', $this->user_id)
            ->where('course_id', $this->course_id)
            ->first();

        if ($existingEnrollment) {
            session()->flash('error', 'User is already enrolled in this course.');
            return;
        }

        try {
            DB::beginTransaction();

            $course = Course::find($this->course_id);
            $coursePrice = $course->price ?? 0;

            // Handle wallet payment if selected
            $finalPaymentMethod = $this->payment_method;
            if ($this->payment_method === 'wallet' && $coursePrice > 0) {
                $paymentSplit = $this->calculateWalletPayment($coursePrice);
                
                if ($paymentSplit['wallet_amount'] > 0) {
                    $this->processWalletPayment(
                        userId: $this->user_id,
                        amount: $paymentSplit['wallet_amount'],
                        type: 'course_payment',
                        description: "Enrollment in {$course->title}",
                        relatedId: null,
                        relatedType: 'App\Models\Enrollment'
                    );
                }

                $finalPaymentMethod = $this->getPaymentMethodWithWallet(
                    $this->payment_method, 
                    $paymentSplit['fully_paid']
                );
            }

            $enrollment = Enrollment::create([
                'user_id' => $this->user_id,
                'course_id' => $this->course_id,
                'status' => $this->status,
                'purchased_at' => $this->purchased_at,
            ]);

            // Send notification
            app(NotificationService::class)->send(
                userId: $this->user_id,
                title: 'Course Enrollment Successful',
                message: "You have been enrolled in {$course->title}",
                type: 'enrollment',
                relatedId: $enrollment->id,
                relatedType: 'App\Models\Enrollment'
            );

            DB::commit();

            session()->flash('success', 'Enrollment created successfully.');
            return redirect()->route('enrollments.index');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to create enrollment: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.enrollment-management.create-enrollment', [
            'users' => User::orderBy('first_name')->get(),
            'courses' => Course::where('status', 'published')->orderBy('title')->get(),
        ]);
    }
}

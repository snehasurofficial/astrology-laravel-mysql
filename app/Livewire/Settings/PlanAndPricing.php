<?php

namespace App\Livewire\Settings;

use App\Models\Plan;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use App\Services\PayPalService;
class PlanAndPricing extends Component
{
    use WithSweetAlert;

    public $plan_id;
    public $plan_hour;
    public $plan_amount;
    public $plan_discount = 0;
    public $plan_sale_price;
    public $plan_validity;
    public $plan_name;
    public $plan_description;
    public $extra_hour_charges;
    public $status = 1;
    public $plan_type = 'hourly';
    public $feature_limits = [];
    public $created_by;
    public $isEdit = false; // 👈 Detect edit mode

    protected $rules = [
        'plan_hour' => 'required|numeric|min:0',
        'plan_amount' => 'required|numeric|min:0',
        'plan_discount' => 'required|numeric|min:0|max:100',
        'plan_sale_price' => 'nullable|numeric|min:0',
        'plan_validity' => 'required|numeric|min:1',
        'extra_hour_charges' => 'required|numeric|min:0',
        'status' => 'required|in:0,1',
        'plan_name' => 'nullable|string|max:255',
        'plan_description' => 'nullable|string',
        'plan_type' => 'nullable|string|max:50',
    ];

    /**
     * 🔄 Auto-calc sale price whenever amount or discount changes
     */
    public function updated($field)
    {
        if (in_array($field, ['plan_amount', 'plan_discount'])) {
            $this->calculateSalePrice();
        }
    }

    public function calculateSalePrice()
    {
        $amount = (float) $this->plan_amount;
        $discount = (float) $this->plan_discount;

        $this->plan_sale_price = ($amount > 0 && $discount >= 0)
            ? round($amount - ($amount * $discount / 100), 2)
            : null;
    }


public function savePlan()
{
    $this->validate();

    $isNew = !$this->plan_id;

    $plan = Plan::updateOrCreate(
        ['id' => $this->plan_id],
        [
            'plan_name' => $this->plan_name,
            'plan_hour' => $this->plan_hour,
            'plan_amount' => $this->plan_amount,
            'plan_discount' => $this->plan_discount,
            'plan_sale_price' => $this->plan_sale_price,
            'plan_validity' => $this->plan_validity,
            'extra_hour_charges' => $this->extra_hour_charges,
            'plan_description' => $this->plan_description,
            'plan_type' => $this->plan_type,
            'feature_limits' => $this->feature_limits,
            'created_by' => auth()->id(),
            'status' => $this->status,
        ]
    );

    // ✅ Create PayPal Plan IDs if new plan
    if ($isNew) {
        try {
            $paypalService = new PayPalService();

            // 👇 Only create Sandbox Plan for now (remove live)
            // $paypalLivePlanId = $paypalService->createPlan($plan, false);

            // Create PayPal Sandbox Plan
            $paypalSandboxPlanId = $paypalService->createPlan($plan, true);

            // Update plan with PayPal IDs
            $plan->update([
                // 'paypal_plan_id' => $paypalLivePlanId, // Comment this out
                'paypal_plan_id_sandbox' => $paypalSandboxPlanId,
            ]);

        } catch (\Exception $e) {
            \Log::error('PayPal Plan Creation Error: ' . $e->getMessage());
            $this->toast('', 'Plan created but PayPal integration failed: ' . $e->getMessage(), 'warning');
        }
    }

    $this->plan_id = $plan->id;

    // ✅ Toast message changes based on mode
    $message = $isNew ? 'Plan created successfully!' : 'Plan updated successfully!';
    $this->toast('', $message, 'success');

    // 🌀 Reset form only if new, else stay on same page
    if ($isNew) {
        $this->resetForm();
    } else {
        return redirect()->route('plans');
    }
}
    /**
     * Save or update plan
     */
    // public function savePlan()
    // {
    //     $this->validate();

    //     $isNew = !$this->plan_id;

    //     $plan = Plan::updateOrCreate(
    //         ['id' => $this->plan_id],
    //         [
    //             'plan_name' => $this->plan_name,
    //             'plan_hour' => $this->plan_hour,
    //             'plan_amount' => $this->plan_amount,
    //             'plan_discount' => $this->plan_discount,
    //             'plan_sale_price' => $this->plan_sale_price,
    //             'plan_validity' => $this->plan_validity,
    //             'extra_hour_charges' => $this->extra_hour_charges,
    //             'plan_description' => $this->plan_description,
    //             'plan_type' => $this->plan_type,
    //             'feature_limits' => $this->feature_limits,
    //             'created_by' => auth()->id(),
    //             'status' => $this->status,
    //         ]
    //     );

    //     $this->plan_id = $plan->id;

    //     // ✅ Toast message changes based on mode
    //     $message = $isNew ? 'Plan created successfully!' : 'Plan updated successfully!';
    //     $this->toast('', $message, 'success');

    //     // 🌀 Reset form only if new, else stay on same page
    //     if ($isNew) {
    //         $this->resetForm();
    //     } else {
    //         // Optional: redirect back to plan list after update
    //         return redirect()->route('plans');
    //     }
    // }

    /**
     * Load existing plan data for editing
     */
    public function mount($id = null)
    {
        if ($id) {
            $plan = Plan::findOrFail($id);
            $this->plan_id = $plan->id;
            $this->plan_hour = $plan->plan_hour;
            $this->plan_amount = $plan->plan_amount;
            $this->plan_discount = $plan->plan_discount;
            $this->plan_sale_price = $plan->plan_sale_price;
            $this->plan_validity = $plan->plan_validity;
            $this->plan_name = $plan->plan_name;
            $this->plan_description = $plan->plan_description;
            $this->extra_hour_charges = $plan->extra_hour_charges;
            $this->plan_type = $plan->plan_type;
            $this->feature_limits = $plan->feature_limits ?? [];
            $this->status = $plan->status;
            $this->isEdit = true; // 👈 set edit mode
        }
    }

    public function render()
    {
        return view('livewire.settings.plan-and-pricing');
    }

    /**
     * Reset form to initial state (after saving)
     */
    public function resetForm()
    {
        $this->reset([
            'plan_id',
            'plan_hour',
            'plan_amount',
            'plan_discount',
            'plan_sale_price',
            'plan_validity',
            'plan_name',
            'plan_description',
            'extra_hour_charges',
            'plan_type',
            'feature_limits',
            'status',
        ]);

        // Re-apply defaults
        $this->plan_discount = 0;
        $this->status = 1;
        $this->plan_type = 'hourly';
        $this->feature_limits = [];
        $this->isEdit = false;
    }

    public function cancel()
    {
        return redirect()->route('plans');
    }
}

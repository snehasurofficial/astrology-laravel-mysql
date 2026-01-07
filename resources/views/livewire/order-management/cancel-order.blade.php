<div>
    <button 
        wire:click="confirmCancel" 
        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
        @if($order->order_status === 'cancelled' || $order->order_status === 'delivered') disabled @endif>
        Cancel Order
    </button>

    @if($showModal)
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Cancel Order #{{ $order->order_number }}</h3>
            
            <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm text-yellow-800">
                    <strong>Refund Information:</strong><br>
                    Original Amount: ₹{{ number_format($order->total_amount, 2) }}<br>
                    Refund Percentage: {{ $refundPercentage }}%<br>
                    Refund Amount: ₹{{ number_format($order->total_amount * ($refundPercentage / 100), 2) }}
                </p>
                @if($refundPercentage < 100)
                <p class="text-xs text-yellow-700 mt-2">
                    ⚠ Partial refund due to order status: {{ $order->order_status }}
                </p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Cancellation Reason <span class="text-red-500">*</span>
                </label>
                <textarea 
                    wire:model="cancelReason" 
                    rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Please provide a reason for cancellation (minimum 10 characters)"></textarea>
                @error('cancelReason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <button 
                    wire:click="$set('showModal', false)" 
                    class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Close
                </button>
                <button 
                    wire:click="cancel" 
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Confirm Cancellation
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

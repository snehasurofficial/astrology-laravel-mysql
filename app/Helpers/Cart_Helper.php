<?php 
    
    use App\Models\Cart;
    use App\Models\Order;
    use App\Models\Brand;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Cookie;

    if(!function_exists('calculate_cart_total')){
        function calculate_cart_total($guest_user_id){
            $userId = Auth::check() ? Auth::id() : Cookie::get('guest_user_id');
            $carts = Cart::with('product')
                ->where('user_id', $userId)
                ->orWhere('user_id',$guest_user_id)
                ->get();

            $totalPrice = $carts->sum('amount');

            return $totalPrice;
        }
    }

    if(!function_exists('calculate_cart_sub_total_by_userId')){
        function calculate_cart_sub_total_by_userId($userId, $guest_user_id)
        {
            $total = 0;
            $cartItems = Cart::with('product', 'productVariationOption')
                ->where('user_id', $userId)
                ->orWhere('user_id',$guest_user_id)
                ->get();

            foreach ($cartItems as $cartItem) {
                // If variation is selected, add its price
                if ($cartItem->product_variation_options_id) {
                    $variation = $cartItem->productVariationOption; // Assuming relation to get variation
                    $variationPrice = $variation ? $variation->price : 0; // Get variation price
                    $total += ($variationPrice) * $cartItem->quantity; // Total with variation
                } else {
                    // No variation, just use the base product price
                    $total += $cartItem->product->price * $cartItem->quantity;
                }
            }

            return $total;
        }
    }

    if (!function_exists('generateOrderNumber')) {
        function generateOrderNumber() {
            $dateTime = date('YmdHis');
            $orderNumber = 'ORD' . $dateTime;
            return $orderNumber;
        }
    }

    if (!function_exists('update_order_number')) {
        function update_order_number($order_id, $order_number)
        {
            $data = array(
                'order_number' => $order_number.$order_id
            );
            Order::where('id', $order_id)->update($data);
        }
    }
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Address;
use Illuminate\Http\Request;
use App\Helpers\CartManagement;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function placeOrder(Request $request){

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street_address' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',
            'payment_method' => 'required|in:cod,sslcommerz,bkash',
        ]);

        $customer = Auth::guard('customer')->user();
        $cart_items = CartManagement::getCartItemsFromCookie();
        $grand_total = CartManagement::calculateGrandTotal($cart_items);

        // 1️⃣ Create order
        $order = Order::create([
            'customer_id' => $customer->id,
            'grand_total' => $grand_total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'status' => 'new',
            'currency' => 'BDT',
            'shipping_cost' => 60,
            'shipping_method' => 'home',
            'notes' => 'Order placed by ' . $customer->name,
        ]);

        // 2️⃣ Save address
        $address = new Address($request->only(['first_name','last_name','phone','street_address','district','zip_code']));
        $order->address()->save($address);

        // 3️⃣ Save order items
        $order->items()->createMany(array_map(fn($item) => [
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'unit_amount' => $item['unit_price'],
            'total_amount' => $item['total_amount'],
        ], $cart_items));

        // Clear cart
        CartManagement::clearCartItems();

        // 4️⃣ Payment method handling
        if ($request->payment_method === 'cod') {
            $order->update(['payment_status' => 'cod_confirmed']);
            return redirect()->route('success', ['order' => $order->id]);
        }

        if ($request->payment_method === 'sslcommerz') {
            return $this->initiateSslCommerzPayment($order, $customer);
        }

        if ($request->payment_method === 'bkash') {
            abort(501, 'bKash not implemented');
        }
    }

    // public function codSuccess($orderId){
            
    //     $order = Auth::guard('customer')->user()->orders()->findOrFail($orderId);
    //     if ($order->payment_method !== 'cod') {
    //         abort(403);
    //     }
    //     return view('checkout.success', compact('order'));
    // }

    private function initiateSslCommerzPayment($order, $customer){

        $store_id = config('store_id');
        $store_passwd = config('store_password');
        $is_live = config('sandbox', true);

        $url = $is_live
            ? 'https://securepay.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php';

        $post_data = [
            'store_id' => $store_id,
            'store_passwd' => $store_passwd,
            'total_amount' => $order->grand_total,
            'currency' => $order->currency,
            'tran_id' => $order->id,
            'success_url' => route('payment.success', ['order' => $order->id, 'signature' => sha1($order->id)]),
            'fail_url' => route('payment.failed', ['order' => $order->id, 'signature' => sha1($order->id)]),
            'cancel_url' => route('payment.cancelled', ['order' => $order->id, 'signature' => sha1($order->id)]),
            'ipn_url' => route('payment.ipn'),
            'cus_name' => $customer->name,
            'cus_email' => $customer->email,
            'cus_add1' => $order->address->street_address ?? '',
            'cus_city' => $order->address->district ?? '',
            'cus_country' => 'Bangladesh',
            'cus_phone' => $order->address->phone ?? '',
            'shipping_method' => 'NO',
            'product_name' => 'Order #' . $order->id,
            'product_category' => 'General',
            'product_profile' => 'general',
        ];

        try {
            $response = Http::asForm()->post($url, $post_data);
            if ($response->successful() && isset($response['GatewayPageURL'])) {
                return redirect()->away($response['GatewayPageURL']);
            } else {
                Log::error('SSLCommerz failed', ['response' => $response->body()]);
                return redirect()->back()->with('error', 'Payment gateway error.');
            }
        } catch (\Throwable $e) {
            Log::error('SSLCommerz exception', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Payment gateway not reachable.');
        }
    }
}

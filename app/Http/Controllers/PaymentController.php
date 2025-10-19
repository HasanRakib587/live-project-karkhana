<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Mail\OrderPlaced;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function success(Request $request){
    
        $orderId = $request->input('order');
        $signature = $request->input('signature');
        if (sha1($orderId) !== $signature) abort(403);

        $order = Order::findOrFail($orderId);
        $order->update(['payment_status' => 'paid']);

        // Send email after payment verified
        Mail::to($order->customer->email)->send(new OrderPlaced($order));

        return view('checkout.success', compact('order'));
    }

    public function failed(Request $request){    
        $orderId = $request->input('order');
        $signature = $request->input('signature');
        if (sha1($orderId) !== $signature) abort(403);

        $order = Order::findOrFail($orderId);
        $order->update(['payment_status' => 'failed']);

        return view('checkout.failed', compact('order'));
    }

    public function cancelled(Request $request){    
        $orderId = $request->input('order');
        $signature = $request->input('signature');
        if (sha1($orderId) !== $signature) abort(403);

        $order = Order::findOrFail($orderId);
        $order->update(['payment_status' => 'cancelled']);

        return view('checkout.cancelled', compact('order'));
    }

    public function ipn(Request $request){    
        $orderId = $request->input('tran_id');
        $order = Order::findOrFail($orderId);

        if ($request->input('status') === 'VALID') {
            $order->update(['payment_status' => 'paid', 'transaction_id' => $request->input('tran_id')]);

            // Send email once verified
            Mail::to($order->customer->email)->send(new OrderPlaced($order));
        }
    }
}

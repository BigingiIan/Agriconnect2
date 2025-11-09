<?php
// app/Http/Controllers/BuyerController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Bid;
use App\Models\Order;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $products = Product::available()->with('farmer')->get();
        $bids = Bid::where('buyer_id', $user->id)->with('product')->get();
        $orders = Order::where('buyer_id', $user->id)->with('product', 'farmer')->get();

        $pendingBids = $bids->where('status', 'pending')->count();
        $activeOrders = $orders->whereIn('status', ['paid', 'shipped'])->count();

        return view('buyer.dashboard', compact(
            'products', 'bids', 'orders', 'pendingBids', 'activeOrders'
        ));
    }

    public function market()
    {
        $products = Product::available()->with('farmer')->get();
        return view('buyer.market', compact('products'));
    }

    public function placeBid(Request $request, Product $product)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0'
        ]);

        if (!$product->accepts_bids) {
            return back()->with('error', 'This product does not accept bids.');
        }

        if ($product->farmer_id == Auth::id()) {
            return back()->with('error', 'You cannot bid on your own product.');
        }

        if (!$product->canBePurchased(1)) {
            return back()->with('error', 'This product is no longer available.');
        }

        Bid::create([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'amount' => $request->amount
        ]);

        // Notify farmer
        Notification::create([
            'user_id' => $product->farmer_id,
            'title' => 'New Bid Received',
            'message' => "A new bid of Ksh " . number_format($request->amount, 2) . " has been placed on your product: {$product->name}",
            'type' => 'info'
        ]);

        return back()->with('success', 'Bid placed successfully! The farmer will review your offer.');
    }

    public function purchaseProduct(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->quantity
        ]);

        if ($product->farmer_id == Auth::id()) {
            return back()->with('error', 'You cannot purchase your own product.');
        }

        if (!$product->canBePurchased($request->quantity)) {
            return back()->with('error', 'This product is no longer available in the requested quantity.');
        }

        // Calculate delivery cost
        $deliveryService = new \App\Services\DeliveryService();
        $deliveryCost = $deliveryService->calculateDeliveryCost(Auth::user(), $product->farmer);

        // Create order
        $order = Order::create([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'farmer_id' => $product->farmer_id,
            'amount' => ($product->price * $request->quantity) + $deliveryCost,
            'quantity' => $request->quantity,
            'delivery_cost' => $deliveryCost,
            'delivery_address' => Auth::user()->address,
            'delivery_lat' => Auth::user()->latitude ?? -1.2921,
            'delivery_lng' => Auth::user()->longitude ?? 36.8219
        ]);

        // Update product quantity
        $product->decrement('quantity', $request->quantity);

        if ($product->quantity <= 0) {
            $product->update(['is_available' => false]);
        }

        // Assign driver
        $deliveryService->assignDriver($order);

        return redirect()->route('buyer.checkout', $order);
    }

    public function checkout(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        return view('buyer.checkout', compact('order'));
    }

    public function processPayment(Request $request, Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'phone' => 'required|string'
        ]);

        // Simulate M-Pesa payment
        $mpesaReceipt = 'MPE' . time() . rand(1000, 9999);

        $order->update([
            'status' => 'paid',
            'mpesa_receipt' => $mpesaReceipt
        ]);

        // Create receipt notification for buyer
        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Payment Successful',
            'message' => "Your payment for order #{$order->id} has been processed. Receipt: {$mpesaReceipt}",
            'type' => 'success',
            'data' => [
                'order_id' => $order->id, 
                'receipt' => $mpesaReceipt,
                'amount' => $order->amount
            ]
        ]);

        // Notify farmer
        Notification::create([
            'user_id' => $order->farmer_id,
            'title' => 'Order Paid',
            'message' => "Order #{$order->id} has been paid. Please prepare the products for delivery.",
            'type' => 'info'
        ]);

        // Notify driver if assigned
        if ($order->driver_id) {
            Notification::create([
                'user_id' => $order->driver_id,
                'title' => 'New Delivery Ready',
                'message' => "Order #{$order->id} has been paid and is ready for pickup.",
                'type' => 'info'
            ]);
        }

        return redirect()->route('buyer.orders')->with('success', 'Payment processed successfully! Your order is being processed.');
    }

    public function orders()
    {
        $orders = Order::where('buyer_id', Auth::id())
            ->with('product', 'farmer', 'driver')
            ->latest()
            ->get();

        return view('buyer.orders', compact('orders'));
    }

    public function trackOrder(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $driverLocation = $order->driver ? $order->driver->driverLocation : null;

        return view('buyer.track-order', compact('order', 'driverLocation'));
    }

    public function bids()
    {
        $bids = Bid::where('buyer_id', Auth::id())
            ->with('product.farmer')
            ->latest()
            ->get();

        return view('buyer.bids', compact('bids'));
    }
}
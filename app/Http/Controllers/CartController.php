<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    private function getCartData(): array
    {
        $sessionCart = session('cart', []);
        $items = [];
        $subtotal = 0;
        $totalQty = 0;

        if (!empty($sessionCart)) {
            $products = Product::with('category')->whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
            foreach ($sessionCart as $productId => $qty) {
                if (isset($products[$productId]) && $qty > 0) {
                    $product = $products[$productId];
                    $unitPrice = $product->effectivePrice();
                    $lineTotal = $unitPrice * $qty;
                    $items[] = [
                        'product' => $product,
                        'qty' => (int) $qty,
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                    $subtotal += $lineTotal;
                    $totalQty += (int) $qty;
                }
            }
        }

        return compact('items', 'subtotal', 'totalQty');
    }

    public function index(): View
    {
        $cartData = $this->getCartData();
        return view('store.cart', $cartData);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session('cart', []);
        $id = (int) $validated['product_id'];
        $qty = (int) ($validated['quantity'] ?? 1);

        $cart[$id] = ($cart[$id] ?? 0) + $qty;
        session(['cart' => $cart]);

        return back()->with('toast', __('store.added_toast'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = session('cart', []);
        $id = (int) $validated['product_id'];
        $qty = (int) $validated['quantity'];

        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $qty;
        }

        session(['cart' => $cart]);
        return back();
    }

    public function remove(Request $request): RedirectResponse
    {
        $id = (int) $request->input('product_id');
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return back()->with('toast', 'تم حذف المنتج من السلة');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');
        return back()->with('toast', 'تم إفراغ السلة');
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $cartData = $this->getCartData();
        if (empty($cartData['items'])) {
            return back()->with('toast', 'سلة المشتريات فارغة، أضف منتجات أولاً.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
            'delivery_method' => ['required', 'in:delivery,pickup'],
            'payment_method' => ['required', 'in:cod,bank,quote'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $settings = Setting::allAsMap();
        $freeThreshold = (int) ($settings['free_shipping_threshold'] ?? 2500);
        $shippingFee = (int) ($settings['shipping_fee'] ?? 15);

        $subtotal = $cartData['subtotal'];
        $shipping = ($validated['delivery_method'] === 'pickup' || $subtotal >= $freeThreshold) ? 0 : $shippingFee;
        $total = $subtotal + $shipping;

        $order = DB::transaction(function () use ($validated, $cartData, $subtotal, $shipping, $total) {
            $order = Order::create([
                'ref_number' => 'NV-' . date('Y') . '-' . random_int(1000, 9999),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? null,
                'city' => $validated['city'],
                'address' => $validated['address'],
                'delivery_method' => $validated['delivery_method'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($cartData['items'] as $entry) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $entry['product']->id,
                    'product_name' => $entry['product']->name_ar,
                    'unit_price' => $entry['unit_price'],
                    'quantity' => $entry['qty'],
                    'line_total' => $entry['line_total'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.confirmation', $order);
    }

    public function confirmation(Order $order): View
    {
        $order->load('items');
        return view('store.order-confirmation', compact('order'));
    }
}

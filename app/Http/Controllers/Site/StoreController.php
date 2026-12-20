<?php

namespace App\Http\Controllers\Site;

use App\Modules\Store\Contracts\PaymentProvider;
use App\Modules\Store\Models\Order;
use App\Modules\Store\Models\Product;
use App\Modules\Store\Support\Store;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreController
{
    public function __construct(private PaymentProvider $payments)
    {
    }

    /** Store home. While the store is switched off, visitors see the "coming soon" page. */
    public function index(): View
    {
        if (! Store::enabled()) {
            return view('site.store');
        }

        $products = Product::query()->published()->orderByDesc('is_featured')->ordered()->paginate(12);

        return view('store.index', ['products' => $products]);
    }

    public function show(string $slug): View
    {
        abort_unless(Store::enabled(), 404);

        $product = Product::query()->published()->where('slug', $slug)->firstOrFail();

        $related = Product::query()->published()->whereKeyNot($product->getKey())
            ->orderByDesc('is_featured')->ordered()->limit(3)->get();

        return view('store.show', ['product' => $product, 'related' => $related]);
    }

    public function checkout(string $slug): View
    {
        abort_unless(Store::enabled(), 404);

        $product = Product::query()->published()->where('slug', $slug)->firstOrFail();

        return view('store.checkout', ['product' => $product, 'methods' => $this->payments->methods()]);
    }

    public function placeOrder(Request $request, string $slug): RedirectResponse
    {
        abort_unless(Store::enabled(), 404);

        $product = Product::query()->published()->where('slug', $slug)->firstOrFail();
        $methods = $this->payments->methods();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],
            'payment_method' => $product->price > 0 ? ['required', Rule::in(array_keys($methods))] : ['nullable'],
        ]);

        $order = DB::transaction(function () use ($data, $product) {
            $order = Order::create([
                'customer_name' => $data['name'],
                'customer_email' => strtolower($data['email']),
                'customer_phone' => $data['phone'] ?? null,
                'status' => Order::STATUS_PENDING,
                'total' => $product->price,
                'payment_method' => $product->price > 0 ? $data['payment_method'] : null,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'title' => $product->title,
                'unit_price' => $product->price,
                'quantity' => 1,
            ]);

            // A free product needs no payment: it is paid at once.
            if ($product->price === 0) {
                $order->markPaid();
            }

            return $order;
        });

        return redirect()->route('orders.show', $order->token);
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Modules\Store\Contracts\PaymentProvider;
use App\Modules\Store\Models\Download;
use App\Modules\Store\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** The customer's own order page. The secret link (token) is the only key; no account is needed. */
class OrderController
{
    public function __construct(private PaymentProvider $payments)
    {
    }

    private function find(string $token): Order
    {
        return Order::query()->where('token', $token)->with(['items.product', 'licenses.product'])->firstOrFail();
    }

    public function show(string $token): View
    {
        $order = $this->find($token);

        return view('orders.show', [
            'order' => $order,
            'instructions' => $order->status === Order::STATUS_PENDING ? $this->payments->instructions($order) : [],
        ]);
    }

    /** Customer tells us how they paid (sender number + TrxID). The admin then checks it. */
    public function submitPayment(Request $request, string $token): RedirectResponse
    {
        $order = $this->find($token);

        if (! in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_AWAITING], true)) {
            return redirect()->route('orders.show', $token);
        }

        $request->merge(['trx_id' => strtoupper(trim((string) $request->input('trx_id')))]);

        $data = $request->validate([
            'sender' => ['required', 'string', 'max:40'],
            'trx_id' => [
                'required', 'string', 'max:60',
                Rule::unique('orders', 'payment_trx_id')
                    ->where('payment_method', $order->payment_method)
                    ->ignore($order->id),
            ],
        ], [
            'trx_id.unique' => __('This Transaction ID was already used. Please check it.'),
        ]);

        $order->update([
            'payment_sender' => $data['sender'],
            'payment_trx_id' => $data['trx_id'],
            'payment_submitted_at' => now(),
            'status' => Order::STATUS_AWAITING,
        ]);

        return redirect()->route('orders.show', $token)->with('status', __('Thank you! We received your payment details and will check them soon.'));
    }

    public function trackForm(): View
    {
        return view('orders.track');
    }

    public function track(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:190'],
        ]);

        $order = Order::query()
            ->where('number', strtoupper(trim($data['number'])))
            ->where('customer_email', strtolower(trim($data['email'])))
            ->first();

        if (! $order) {
            return back()->withInput()->withErrors(['number' => __('We could not find an order with these details.')]);
        }

        return redirect()->route('orders.show', $order->token);
    }

    /** Streams a file from the private disk. Only for paid orders, and only within the download limit. */
    public function download(Request $request, string $token, int $index): StreamedResponse
    {
        $order = $this->find($token);
        abort_unless($order->isPaid(), 403);

        foreach ($order->items as $item) {
            $product = $item->product;
            $file = collect($product?->fileList() ?? [])->firstWhere('index', $index);

            if (! $file) {
                continue;
            }

            $disk = Storage::disk('local');
            abort_unless($disk->exists($file['path']), 404);

            if ($product->download_limit) {
                $used = Download::query()->where('order_id', $order->id)
                    ->where('product_id', $product->id)->where('file_index', $index)->count();
                abort_if($used >= $product->download_limit, 403, __('Download limit reached. Please contact us.'));
            }

            Download::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'file_index' => $index,
                'ip' => $request->ip(),
            ]);

            return $disk->download($file['path'], $file['name']);
        }

        abort(404);
    }
}

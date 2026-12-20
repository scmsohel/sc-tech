@php
    $label = \App\Modules\Store\Models\Order::STATUSES[$order->status] ?? $order->status;
    $variant = ['paid' => 'success', 'awaiting_verification' => 'brand'][$order->status] ?? 'muted';
@endphp
<x-layouts.app :title="__('Order').' '.$order->number" :noindex="true">
    <x-page-header :title="__('Order').' '.$order->number" :crumbs="[__('Store') => route('store'), $order->number => null]" />

    <section class="mx-auto max-w-3xl space-y-6 px-4 pb-4 sm:px-6">
        @if (session('status'))
            <div role="status" class="rounded-2xl border border-success/40 bg-success/10 px-4 py-3 font-semibold">{{ session('status') }}</div>
        @endif

        <x-card :hover="false">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <x-badge :variant="$variant">{{ __($label) }}</x-badge>
                <span class="text-xl font-extrabold">{{ $order->total_label }}</span>
            </div>
            <ul class="mt-4 divide-y divide-line">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-4 py-2"><span>{{ $item->title }}</span><span class="text-muted">{{ \App\Modules\Store\Support\Money::format($item->unit_price) }}</span></li>
                @endforeach
            </ul>
            <p class="mt-4 text-xs text-muted">{{ __('Save this page address. It is the only way to open your order and downloads. You can also use "Find your order" with your order number and email.') }}</p>
        </x-card>

        @if ($order->status === 'pending')
            <x-card :hover="false">
                <h2 class="text-lg font-extrabold">{{ __('How to pay') }}</h2>
                @if ($instructions)
                    <ol class="mt-3 list-decimal space-y-2 pl-5 text-muted">
                        @foreach ($instructions as $line)<li>{{ $line }}</li>@endforeach
                    </ol>
                @else
                    <p class="mt-3 text-muted">{{ __('Payment details are not available right now. Please contact us.') }}</p>
                @endif
            </x-card>
        @endif

        @if (in_array($order->status, ['pending', 'awaiting_verification'], true))
            <x-card :hover="false">
                <h2 class="text-lg font-extrabold">{{ $order->status === 'pending' ? __('I have paid') : __('Payment details sent') }}</h2>
                @if ($order->status === 'awaiting_verification')
                    <p class="mt-2 text-muted">{{ __('We will check your payment and unlock your order. You can open this page again later.') }}</p>
                @endif
                <form method="POST" action="{{ route('orders.payment', $order->token) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-input name="sender" :label="__('Number you sent money from')" :value="$order->payment_sender" required />
                    <x-input name="trx_id" :label="__('Transaction ID (TrxID)')" :value="$order->payment_trx_id" required />
                    <x-button type="submit">{{ $order->status === 'pending' ? __('Submit payment details') : __('Update details') }}</x-button>
                </form>
            </x-card>
        @endif

        @if ($order->status === 'paid')
            @foreach ($order->licenses as $license)
                <x-card :hover="false">
                    <h2 class="text-lg font-extrabold">{{ __('Licence key') }}: {{ $license->product?->title }}</h2>
                    <p class="mt-2 break-all rounded-xl bg-brand/10 px-4 py-3 font-mono text-lg font-bold tracking-wider">{{ $license->key }}</p>
                    <p class="mt-2 text-sm text-muted">
                        @if ($license->status !== 'active'){{ __('This licence was revoked.') }}
                        @elseif ($license->expires_at){{ __('Valid until :date', ['date' => $license->expires_at->format('M j, Y')]) }}
                        @else{{ __('Does not expire.') }}@endif
                    </p>
                </x-card>
            @endforeach

            @foreach ($order->items as $item)
                @php $files = $item->product?->fileList() ?? []; @endphp
                @if ($files)
                    <x-card :hover="false">
                        <h2 class="text-lg font-extrabold">{{ __('Downloads') }}: {{ $item->title }}</h2>
                        <ul class="mt-3 space-y-2">
                            @foreach ($files as $file)
                                <li><a href="{{ route('orders.download', [$order->token, $file['index']]) }}" class="inline-flex items-center gap-2 font-semibold text-primary underline">{{ $file['name'] }}</a></li>
                            @endforeach
                        </ul>
                        @if ($item->product?->download_limit)
                            <p class="mt-3 text-xs text-muted">{{ __('Each file can be downloaded :n times.', ['n' => $item->product->download_limit]) }}</p>
                        @endif
                    </x-card>
                @endif
            @endforeach
        @endif

        @if ($order->status === 'cancelled')
            <x-card :hover="false"><p class="text-muted">{{ __('This order was cancelled. Contact us if you think this is a mistake.') }}</p></x-card>
        @endif
    </section>
</x-layouts.app>

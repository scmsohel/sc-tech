<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Settings\Models\Setting;
use App\Modules\Store\Models\Download;
use App\Modules\Store\Models\License;
use App\Modules\Store\Models\Order;
use App\Modules\Store\Models\Product;
use App\Modules\Store\Support\Money;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SiteDefaultsSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(SiteDefaultsSeeder::class);
        Filament::setCurrentPanel('admin');
    }

    private function openStore(): void
    {
        Setting::where('key', 'store_enabled')->update(['value' => '1']);
        Setting::where('key', 'store_bkash_number')->update(['value' => '01700000000']);
        \Illuminate\Support\Facades\Cache::forget('sctech.settings');
    }

    private function product(array $attrs = []): Product
    {
        return Product::create($attrs + [
            'title' => 'Script Pack',
            'tagline' => 'Useful scripts',
            'kind' => 'download',
            'price' => 49900,
            'status' => 'published',
        ]);
    }

    private function order(Product $product, string $status = 'pending'): Order
    {
        $order = Order::create([
            'customer_name' => 'Rahim',
            'customer_email' => 'rahim@example.com',
            'status' => $status,
            'total' => $product->price,
            'payment_method' => 'bkash',
        ]);
        $order->items()->create(['product_id' => $product->id, 'title' => $product->title, 'unit_price' => $product->price, 'quantity' => 1]);

        return $order;
    }

    public function test_money_helpers_use_paisa(): void
    {
        $this->assertSame('৳499', Money::format(49900));
        $this->assertSame('৳499.50', Money::format(49950));
        $this->assertSame(49950, Money::toPaisa('499.50'));
        $this->assertSame(0, Money::toPaisa(''));
    }

    public function test_store_is_closed_by_default(): void
    {
        $product = $this->product();

        $this->get('/store')->assertOk()->assertSee('Coming soon');
        $this->get('/store/'.$product->slug)->assertNotFound();
        $this->get('/store/'.$product->slug.'/checkout')->assertNotFound();
    }

    public function test_open_store_lists_and_shows_published_products_only(): void
    {
        $this->openStore();
        $product = $this->product();
        $draft = $this->product(['title' => 'Secret Draft', 'status' => 'draft']);

        $this->get('/store')->assertOk()->assertSee('Script Pack')->assertSee('৳499')->assertDontSee('Secret Draft');
        $this->get('/store/'.$product->slug)->assertOk()->assertSee('Buy Now');
        $this->get('/store/'.$draft->slug)->assertNotFound();
    }

    public function test_checkout_creates_an_order_with_price_in_paisa(): void
    {
        $this->openStore();
        $product = $this->product();

        $response = $this->post('/store/'.$product->slug.'/checkout', [
            'name' => 'Rahim', 'email' => 'Rahim@Example.com', 'phone' => '01711111111', 'payment_method' => 'bkash',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.show', $order->token));
        $this->assertSame(49900, $order->total);
        $this->assertSame('rahim@example.com', $order->customer_email);
        $this->assertSame('pending', $order->status);
        $this->assertStringStartsWith('SC-', $order->number);
        $this->assertSame(1, $order->items()->count());

        $this->get('/orders/'.$order->token)->assertOk()->assertSee('01700000000')->assertSee($order->number);
    }

    public function test_checkout_rejects_a_method_that_is_not_set_up(): void
    {
        $this->openStore();
        $product = $this->product();

        $this->post('/store/'.$product->slug.'/checkout', [
            'name' => 'Rahim', 'email' => 'r@example.com', 'payment_method' => 'nagad',
        ])->assertSessionHasErrors('payment_method');

        $this->assertSame(0, Order::count());
    }

    public function test_customer_submits_trx_id_and_it_cannot_be_reused(): void
    {
        $this->openStore();
        $product = $this->product();
        $first = $this->order($product);
        $second = $this->order($product);

        $this->post('/orders/'.$first->token.'/payment', ['sender' => '01711111111', 'trx_id' => 'abc123'])
            ->assertRedirect(route('orders.show', $first->token));

        $first->refresh();
        $this->assertSame('awaiting_verification', $first->status);
        $this->assertSame('ABC123', $first->payment_trx_id);

        $this->post('/orders/'.$second->token.'/payment', ['sender' => '01722222222', 'trx_id' => 'ABC123'])
            ->assertSessionHasErrors('trx_id');
        $this->assertSame('pending', $second->fresh()->status);
    }

    public function test_downloads_need_a_paid_order_and_respect_the_limit(): void
    {
        $this->openStore();
        Storage::fake('local');
        Storage::disk('local')->put('store/files/abcd1234-pack.zip', 'file-content');

        $product = $this->product(['files' => ['store/files/abcd1234-pack.zip'], 'download_limit' => 2]);
        $order = $this->order($product, 'awaiting_verification');

        // Not paid yet.
        $this->get("/orders/{$order->token}/download/0")->assertForbidden();

        $order->markPaid();
        $this->get('/orders/'.$order->token)->assertOk()->assertSee('pack.zip');

        $this->get("/orders/{$order->token}/download/0")->assertOk();
        $this->get("/orders/{$order->token}/download/0")->assertOk();
        $this->get("/orders/{$order->token}/download/0")->assertForbidden();
        $this->assertSame(2, Download::count());

        // Unknown file number and wrong token.
        $this->get("/orders/{$order->token}/download/9")->assertNotFound();
        $this->get('/orders/not-a-real-token/download/0')->assertNotFound();
    }

    public function test_marking_paid_creates_one_licence_and_subscription_expires(): void
    {
        $license = $this->product(['title' => 'Tool', 'kind' => 'license']);
        $sub = $this->product(['title' => 'Plan', 'kind' => 'subscription', 'billing_days' => 30]);

        $o1 = $this->order($license, 'awaiting_verification');
        $o1->markPaid();
        $o1->markPaid(); // twice: still one licence

        $this->assertSame(1, License::where('order_id', $o1->id)->count());
        $key = License::where('order_id', $o1->id)->first();
        $this->assertNull($key->expires_at);
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{5}(-[A-Z0-9]{5}){3}$/', $key->key);

        $o2 = $this->order($sub);
        $o2->markPaid();
        $this->assertTrue(License::where('order_id', $o2->id)->first()->expires_at->isFuture());

        $this->openStore();
        $this->get('/orders/'.$o1->token)->assertOk()->assertSee($key->key);
    }

    public function test_free_product_is_paid_at_once(): void
    {
        $this->openStore();
        $product = $this->product(['title' => 'Free Tool', 'price' => 0, 'kind' => 'license']);

        $this->post('/store/'.$product->slug.'/checkout', ['name' => 'Karim', 'email' => 'k@example.com']);

        $order = Order::firstOrFail();
        $this->assertSame('paid', $order->status);
        $this->assertSame(1, $order->licenses()->count());
    }

    public function test_track_order_needs_matching_number_and_email(): void
    {
        $product = $this->product();
        $order = $this->order($product);

        $this->post('/orders/track', ['number' => $order->number, 'email' => 'wrong@example.com'])
            ->assertSessionHasErrors('number');

        $this->post('/orders/track', ['number' => strtolower($order->number), 'email' => 'RAHIM@example.com'])
            ->assertRedirect(route('orders.show', $order->token));
    }

    public function test_admin_pages_orders_and_licences_are_super_admin_only(): void
    {
        $editor = User::factory()->create()->assignRole('editor');
        $admin = User::factory()->create()->assignRole('super-admin');

        $this->actingAs($editor)->get('/admin/products')->assertOk();
        $this->actingAs($editor)->get('/admin/products/create')->assertOk();
        $this->actingAs($editor)->get('/admin/orders')->assertForbidden();
        $this->actingAs($editor)->get('/admin/licenses')->assertForbidden();

        $order = $this->order($this->product());
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/orders/'.$order->id)->assertOk();
        $this->actingAs($admin)->get('/admin/licenses')->assertOk();
    }

    public function test_sitemap_has_products_only_when_store_is_open(): void
    {
        $product = $this->product();

        $this->get('/sitemap.xml')->assertDontSee('/store/'.$product->slug, false);

        $this->openStore();
        $this->get('/sitemap.xml')->assertSee('/store/'.$product->slug, false);
    }
}

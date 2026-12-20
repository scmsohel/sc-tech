<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Money is always stored as whole paisa (1 taka = 100 paisa), never as decimals.
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->longText('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('kind', 20)->default('download'); // download | license | subscription
            $table->unsignedBigInteger('price')->default(0);
            $table->unsignedBigInteger('compare_price')->nullable(); // old price shown crossed out
            $table->unsignedInteger('billing_days')->nullable(); // subscriptions: days a licence lasts
            $table->json('files')->nullable(); // paths on the private disk
            $table->unsignedSmallInteger('download_limit')->nullable(); // per file, per order; empty = unlimited
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->string('token', 64)->unique(); // secret in the customer's order link
            $table->string('customer_name');
            $table->string('customer_email')->index();
            $table->string('customer_phone', 30)->nullable();
            $table->string('status', 30)->default('pending')->index(); // pending | awaiting_verification | paid | cancelled
            $table->unsignedBigInteger('total')->default(0);
            $table->string('currency', 3)->default('BDT');
            $table->string('payment_method', 30)->nullable();
            $table->string('payment_sender', 40)->nullable();
            $table->string('payment_trx_id', 60)->nullable();
            $table->timestamp('payment_submitted_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            // The same transaction id cannot pay two orders.
            $table->unique(['payment_method', 'payment_trx_id']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title'); // copied from the product at purchase time
            $table->unsignedBigInteger('unit_price');
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();
        });

        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('key')->unique();
            $table->string('email')->index();
            $table->string('status', 20)->default('active'); // active | revoked
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('file_index');
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
        Schema::dropIfExists('licenses');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};

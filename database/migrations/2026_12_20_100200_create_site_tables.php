<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('path');
            $table->string('disk', 30)->default('public');
            $table->string('alt')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Editable blocks of the homepage (hero, gateway banner, call to action ...).
        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();
            $table->string('name');
            $table->string('eyebrow', 100)->nullable();   // small label above the heading
            $table->text('heading')->nullable();           // hero: 2nd line is shown in colour
            $table->text('subheading')->nullable();
            $table->text('body')->nullable();
            $table->string('button_text', 60)->nullable();
            $table->string('button_url')->nullable();
            $table->string('secondary_button_text', 60)->nullable();
            $table->string('secondary_button_url')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Simple site-wide settings (name, contact email, social links ...).
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->string('label');
            $table->string('group', 50)->default('general');
            $table->string('type', 20)->default('text'); // text | textarea | url | email
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('media');
    }
};

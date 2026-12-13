<?php

use App\Enums\ListingPriceType;
use App\Enums\ListingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->string('title', 160);
            $table->text('description');
            $table->string('status', 20)->default(ListingStatus::PendingReview->value);
            $table->string('price_type', 16)->default(ListingPriceType::Fixed->value);
            $table->unsignedBigInteger('price_minor')->nullable();
            $table->char('currency', 3)->nullable();
            $table->string('contact_phone', 32)->nullable();
            $table->string('contact_url', 2048)->nullable();
            $table->boolean('show_phone')->default(false);
            $table->boolean('show_contact_url')->default(false);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'status', 'created_at']);
            $table->index(['status', 'expires_at', 'published_at']);
            $table->index(['category_id', 'status', 'published_at']);
            $table->index(['location_id', 'status', 'published_at']);
            $table->index(['currency', 'price_minor']);
        });

        Schema::create('listing_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_attribute_id')->constrained()->restrictOnDelete();
            $table->text('value');
            $table->timestamps();

            $table->unique(['listing_id', 'category_attribute_id'], 'listing_attribute_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listing_attribute_values');
        Schema::dropIfExists('listings');
    }
};

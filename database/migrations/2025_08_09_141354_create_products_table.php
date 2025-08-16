<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This method is called when you run "php artisan migrate".
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID and primary key
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 8, 2); // Price with 8 total digits, 2 after decimal
            $table->integer('stock');
            $table->string('image_url')->nullable(); // The image URL can be empty
            $table->timestamps(); // Creates `created_at` and `updated_at` columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * This method is called when you run "php artisan migrate:rollback".
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

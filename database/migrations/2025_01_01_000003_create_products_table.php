<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('brand');
            $table->bigInteger('price');
            $table->string('gender');
            $table->string('upper_material')->nullable();
            $table->string('sole_material')->nullable();
            $table->integer('weight_gram')->nullable();
            $table->string('cushioning_level')->nullable();
            $table->string('color_options')->nullable();
            $table->string('size_range')->nullable();
            $table->boolean('waterproof')->default(false);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            // Add vector column using raw SQL (pgvector)
            DB::statement('ALTER TABLE products ADD COLUMN embedding vector(768)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

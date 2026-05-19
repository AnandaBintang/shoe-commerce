<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('session_id')->nullable();
            $table->text('query');
            $table->integer('top_k');
            $table->json('retrieved_products')->nullable();
            $table->json('relevance_classifications')->nullable();
            $table->decimal('noise_ratio', 5, 4)->nullable();
            $table->text('response')->nullable();
            $table->integer('response_time_ms')->nullable();
            $table->string('embedding_model')->nullable();
            $table->string('chat_model')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_logs');
    }
};

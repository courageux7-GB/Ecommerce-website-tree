<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('visitor_name', 150);
            $table->string('visitor_email')->nullable();
            $table->string('page_url')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open')->index();
            $table->unsignedInteger('unread_for_agent')->default(0);
            $table->unsignedInteger('unread_for_client')->default(0);
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_conversation_id')->constrained()->cascadeOnDelete();
            $table->enum('sender_type', ['client', 'agent']);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_name', 150);
            $table->text('body');
            $table->timestamps();

            $table->index(['chat_conversation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_conversations');
    }
};

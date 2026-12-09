<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_messages', function (Blueprint $table) {
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->index(['type', 'is_visible', 'created_at'], 'user_messages_reviews_visibility_index');
        });
    }

    public function down(): void
    {
        Schema::table('user_messages', function (Blueprint $table) {
            $table->dropIndex('user_messages_reviews_visibility_index');
            $table->dropColumn(['rating', 'is_visible']);
        });
    }
};

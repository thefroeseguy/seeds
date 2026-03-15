<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('small_group_id')->nullable()->constrained('small_groups')->nullOnDelete();
            $table->foreignId('church_id')->constrained('churches')->cascadeOnDelete();
            $table->text('content');
            $table->enum('visibility', ['leaders', 'small_group', 'youth_group'])->default('small_group');
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_requests');
    }
};

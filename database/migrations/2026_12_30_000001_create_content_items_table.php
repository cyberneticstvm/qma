<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('content_items', function (Blueprint $table): void {
            $table->id();
            $table->string('kind', 24);
            $table->string('slug', 170);
            $table->string('title', 180);
            $table->text('summary')->nullable();
            $table->string('category', 80)->nullable();
            $table->date('date')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->json('details');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['kind', 'slug']);
            $table->index(['kind', 'published_at', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_items');
    }
};

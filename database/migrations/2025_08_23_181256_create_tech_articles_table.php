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
        Schema::create('tech_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('ta_topics_id')->constrained()->onUpdate('cascade')->onDelete('restrict');
            $table->string('thumbnail');
            $table->string('srcThumbnail');
            $table->longText('content1');
            $table->longText('content2');
            $table->longText('content3');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tech_articles');
    }
};

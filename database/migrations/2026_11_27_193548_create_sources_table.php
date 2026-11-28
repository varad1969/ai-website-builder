<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['pdf', 'link', 'google', 'social', 'photo', 'web_search']);
            $table->string('url')->nullable();
            $table->string('path')->nullable();
            $table->longText('extracted_text')->nullable();
            $table->enum('status', ['ok', 'blocked', 'failed'])->default('ok');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sources');
    }
};
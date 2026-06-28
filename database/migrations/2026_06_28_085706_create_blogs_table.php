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
        Schema::create('blogs', function (Blueprint $table) {

            $table->id();

            /*
             |--------------------------------------------------------------------------
             | Admin Relationship
             |--------------------------------------------------------------------------
             |
             | Every blog belongs to one admin.
             |
             */

            $table->foreignId('admin_id')
                  ->constrained()
                  ->cascadeOnDelete();

            /*
             |--------------------------------------------------------------------------
             | Blog Title
             |--------------------------------------------------------------------------
             */

            $table->string('title');

            /*
             |--------------------------------------------------------------------------
             | Blog Content
             |--------------------------------------------------------------------------
             */

            $table->longText('content');

            /*
             |--------------------------------------------------------------------------
             | Blog Image
             |--------------------------------------------------------------------------
             */

            $table->string('image')->nullable();

            /*
             |--------------------------------------------------------------------------
             | Laravel Timestamps
             |--------------------------------------------------------------------------
             */

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
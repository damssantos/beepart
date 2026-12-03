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
        Schema::create('event_submissions', function (Blueprint $table): void {
            $table->id();
            $table->string('type')->default('event');
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category');
            $table->string('organizer');
            $table->string('event_date');
            $table->string('event_time')->default('09.00 - 17.00 WIB');
            $table->string('location');
            $table->string('price');
            $table->string('contact');
            $table->text('description');
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_submissions');
    }
};

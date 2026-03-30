<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * This migration is the standard spatie/laravel-activitylog migration.
     * Run: php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"
     * The migration below mirrors it with our additional indexes for the Audit Log UI.
     */
    public function up(): void
    {
        Schema::create('activity_log', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableMorphs('subject', 'subject');      // the model that was changed
            $table->string('event')->nullable();
            $table->nullableMorphs('causer', 'causer');        // the user who caused it
            $table->json('properties')->nullable();            // old/new values
            $table->uuid('batch_uuid')->nullable();            // group bulk-operation logs
            $table->timestamps();

            $table->index('log_name');
            $table->index('event');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_log');
    }
};

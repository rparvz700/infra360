<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stores config for the external ticket system API
        Schema::create('ticket_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Default Ticket System');
            $table->string('base_url');
            $table->string('api_key');               // stored encrypted
            $table->string('api_version')->default('v1');
            $table->json('headers')->nullable();     // extra headers if needed
            $table->boolean('is_active')->default(true);
            $table->integer('timeout')->default(30); // seconds
            $table->integer('retry_attempts')->default(3);
            $table->timestamps();
        });

        // Stores individual ticket references linked to assets
        Schema::create('asset_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');      // who created the ticket
            $table->string('external_ticket_id');                    // ID from external system
            $table->string('ticket_number')->nullable();             // human-readable ticket #
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('open');               // synced from external API
            $table->string('priority')->nullable();
            $table->json('external_data')->nullable();               // full response cache
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index(['asset_id']);
            $table->index(['external_ticket_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_tickets');
        Schema::dropIfExists('ticket_integrations');
    }
};

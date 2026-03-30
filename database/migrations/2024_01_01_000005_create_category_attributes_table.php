<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('asset_categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->enum('type', [
                'text',
                'number',
                'date',
                'datetime',
                'boolean',
                'select',
                'multiselect',
                'url',
                'email',
                'textarea',
            ])->default('text');
            $table->json('options')->nullable();        // for select/multiselect: ["Option A", "Option B"]
            $table->string('unit')->nullable();         // e.g. "GB", "inch", "kg"
            $table->string('default_value')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_searchable')->default(false);
            $table->boolean('show_in_list')->default(false);   // show as column in asset list view
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_attributes');
    }
};

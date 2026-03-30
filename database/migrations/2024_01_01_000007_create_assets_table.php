<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('asset_tag')->unique();          // e.g. LAP-00042
            $table->string('serial_number')->nullable()->index();
            $table->string('model')->nullable();
            $table->string('manufacturer')->nullable();

            $table->foreignId('category_id')->constrained('asset_categories');
            $table->foreignId('stock_status_id')->constrained('stock_statuses');
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();

            // Current assignment (denormalized for quick lookup)
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at')->nullable();

            // Purchase info
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 12, 2)->nullable();
            $table->string('purchase_order_number')->nullable();
            $table->string('purchase_requisition_number')->nullable();
            $table->string('work_completion_certificate_number')->nullable();
            $table->string('invoice_number')->nullable();
            $table->date('warranty_expiry')->nullable();

            // Lifecycle
            $table->date('eol_date')->nullable();           // end of life
            $table->integer('expected_lifespan')->nullable(); // in months

            $table->text('notes')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'stock_status_id']);
            $table->index('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};

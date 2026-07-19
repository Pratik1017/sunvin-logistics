<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lorry_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('lr_number')->unique();
            $table->date('lr_date');
            $table->enum('status', ['draft', 'final', 'cancelled'])->default('draft');

            // Consignor (From)
            $table->string('consignor_name');
            $table->text('consignor_address');
            $table->string('consignor_phone', 20)->nullable();
            $table->string('consignor_gst', 20)->nullable();

            // Consignee (To)
            $table->string('consignee_name');
            $table->text('consignee_address');
            $table->string('consignee_phone', 20)->nullable();
            $table->string('consignee_gst', 20)->nullable();

            // Shipment Info
            $table->string('origin');
            $table->string('destination');
            $table->string('vehicle_number', 20)->nullable();
            $table->string('vehicle_type', 50)->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone', 20)->nullable();

            // Goods Details
            $table->unsignedInteger('no_of_packages')->default(1);
            $table->text('description_of_goods');
            $table->decimal('actual_weight_kg', 10, 2);
            $table->decimal('charged_weight_kg', 10, 2)->nullable();
            $table->string('invoice_number')->nullable();
            $table->decimal('invoice_value', 12, 2)->nullable();

            // Charges
            $table->decimal('freight_charges', 10, 2)->default(0);
            $table->decimal('surcharges', 10, 2)->default(0);
            $table->decimal('gst_percent', 5, 2)->default(0);
            $table->decimal('gst_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('payment_mode', 30)->default('to_pay');

            // Metadata
            $table->string('delivery_type', 30)->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Indexes
            $table->index('lr_date');
            $table->index('status');
            $table->index('consignor_name');
            $table->index('consignee_name');
            $table->index('origin');
            $table->index('destination');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lorry_receipts');
    }
};

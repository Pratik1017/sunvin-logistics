<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('origin_hub_id')->constrained('hubs');
            $table->foreignId('destination_hub_id')->constrained('hubs');
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tracking_id')->unique();
            $table->string('service_type');
            $table->string('status')->default('booked');
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->text('pickup_address');
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->text('delivery_address');
            $table->decimal('weight_kg', 10, 2)->default(0);
            $table->decimal('charge_amount', 12, 2)->default(0);
            $table->dateTime('pickup_scheduled_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};

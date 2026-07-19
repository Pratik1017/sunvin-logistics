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
        // Workers table indexes
        if (Schema::hasTable('workers')) {
            Schema::table('workers', function (Blueprint $table) {
                $table->index('phone_number');
                $table->index('status');
                $table->index('assigned_hub');
                $table->index('email');
            });
        }

        // Shipments table indexes
        if (Schema::hasTable('shipments')) {
            Schema::table('shipments', function (Blueprint $table) {
                $table->index('driver_id');
                $table->index('status');
                $table->index('tracking_id');
                $table->index('customer_id');
                $table->index(['origin_hub_id', 'destination_hub_id']);
            });
        }

        // Tracking logs indexes
        if (Schema::hasTable('tracking_logs')) {
            Schema::table('tracking_logs', function (Blueprint $table) {
                $table->index('shipment_id');
                $table->index('status');
            });
        }

        // Documents table indexes
        if (Schema::hasTable('documents')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->index('worker_id');
                $table->index('verification_status');
            });
        }

        // Drivers table indexes
        if (Schema::hasTable('drivers')) {
            Schema::table('drivers', function (Blueprint $table) {
                $table->index('user_id');
                $table->index('status');
            });
        }

        // Customers table indexes
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->index('user_id');
            });
        }

        // Invoices table indexes
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->index('customer_id');
                $table->index('status');
            });
        }

        // Pickup requests indexes
        if (Schema::hasTable('pickup_requests')) {
            Schema::table('pickup_requests', function (Blueprint $table) {
                $table->index('customer_id');
                $table->index('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Indexes are automatically dropped when the migration is rolled back
    }
};

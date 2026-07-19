<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lorry_receipts', function (Blueprint $table) {
            $table->string('customer_ref_no')->nullable()->after('lr_number');
            $table->string('issuing_branch')->nullable()->after('status');
            $table->string('booked_at_risk', 30)->default('owner_risk')->after('status');

            // E-way Bill
            $table->string('e_way_bill_no')->nullable()->after('remarks');
            $table->date('e_way_bill_date')->nullable()->after('e_way_bill_no');
            $table->date('e_way_bill_expiry')->nullable()->after('e_way_bill_date');

            // Shipment type & billing
            $table->string('shipment_type', 10)->default('FTL')->after('delivery_type');
            $table->string('gst_payable_by', 20)->default('consignor')->after('shipment_type');
            $table->string('billing_type', 20)->default('TBB')->after('gst_payable_by');
            $table->string('movement_type', 20)->default('INBOUND')->after('billing_type');
            $table->string('service_type', 20)->default('NORMAL')->after('movement_type');

            // Vehicle timings
            $table->dateTime('expected_collection_date')->nullable()->after('driver_phone');
            $table->dateTime('expected_delivery_date')->nullable()->after('expected_collection_date');
            $table->dateTime('vehicle_in_origin')->nullable()->after('expected_delivery_date');
            $table->dateTime('vehicle_out_origin')->nullable()->after('vehicle_in_origin');
            $table->dateTime('vehicle_in_destination')->nullable()->after('vehicle_out_origin');
            $table->dateTime('vehicle_out_destination')->nullable()->after('vehicle_in_destination');

            // Package dimensions
            $table->string('package_type', 30)->default('PACKAGES')->after('no_of_packages');
            $table->decimal('length_cm', 8, 2)->nullable()->after('package_type');
            $table->decimal('width_cm', 8, 2)->nullable()->after('length_cm');
            $table->decimal('height_cm', 8, 2)->nullable()->after('width_cm');
            $table->decimal('volume_cbm', 10, 4)->nullable()->after('height_cm');
        });
    }

    public function down(): void
    {
        Schema::table('lorry_receipts', function (Blueprint $table) {
            $table->dropColumn([
                'customer_ref_no', 'issuing_branch', 'booked_at_risk',
                'e_way_bill_no', 'e_way_bill_date', 'e_way_bill_expiry',
                'shipment_type', 'gst_payable_by', 'billing_type', 'movement_type', 'service_type',
                'expected_collection_date', 'expected_delivery_date',
                'vehicle_in_origin', 'vehicle_out_origin', 'vehicle_in_destination', 'vehicle_out_destination',
                'package_type', 'length_cm', 'width_cm', 'height_cm', 'volume_cbm',
            ]);
        });
    }
};

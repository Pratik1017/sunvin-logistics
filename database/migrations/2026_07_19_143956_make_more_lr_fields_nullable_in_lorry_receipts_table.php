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
        Schema::table('lorry_receipts', function (Blueprint $table) {
            $table->string('booked_at_risk', 30)->nullable()->change();
            $table->string('shipment_type', 10)->nullable()->change();
            $table->string('gst_payable_by', 20)->nullable()->change();
            $table->string('billing_type', 20)->nullable()->change();
            $table->string('movement_type', 20)->nullable()->change();
            $table->string('service_type', 20)->nullable()->change();
            $table->string('package_type', 30)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lorry_receipts', function (Blueprint $table) {
            //
        });
    }
};

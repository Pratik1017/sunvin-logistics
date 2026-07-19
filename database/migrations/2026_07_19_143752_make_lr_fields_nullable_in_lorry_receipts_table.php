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
            $table->date('lr_date')->nullable()->change();
            $table->string('consignor_name')->nullable()->change();
            $table->text('consignor_address')->nullable()->change();
            $table->string('consignee_name')->nullable()->change();
            $table->text('consignee_address')->nullable()->change();
            $table->string('origin')->nullable()->change();
            $table->string('destination')->nullable()->change();
            $table->unsignedInteger('no_of_packages')->nullable()->change();
            $table->text('description_of_goods')->nullable()->change();
            $table->decimal('actual_weight_kg', 10, 2)->nullable()->change();
            $table->decimal('freight_charges', 10, 2)->nullable()->change();
            $table->decimal('surcharges', 10, 2)->nullable()->change();
            $table->decimal('gst_percent', 5, 2)->nullable()->change();
            $table->decimal('gst_amount', 10, 2)->nullable()->change();
            $table->decimal('total_amount', 12, 2)->nullable()->change();
            $table->string('payment_mode', 30)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lorry_receipts', function (Blueprint $table) {
            // Irreversible realistically due to nulls that might have been entered
        });
    }
};

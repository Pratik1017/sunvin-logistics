<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('invoice_type')->default('tax_invoice')->after('invoice_number');
            $table->string('payment_terms')->nullable()->after('due_date');
            $table->string('place_of_supply')->nullable()->after('payment_terms');
            $table->text('billing_address')->nullable()->after('place_of_supply');
            $table->string('consignee_name')->nullable()->after('billing_address');
            $table->text('consignee_address')->nullable()->after('consignee_name');
            $table->string('sac_code', 16)->nullable()->after('consignee_address');
            $table->decimal('freight_amount', 12, 2)->default(0)->after('sac_code');
            $table->decimal('fuel_surcharge', 12, 2)->default(0)->after('freight_amount');
            $table->decimal('handling_charges', 12, 2)->default(0)->after('fuel_surcharge');
            $table->decimal('insurance_charges', 12, 2)->default(0)->after('handling_charges');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('insurance_charges');
            $table->text('notes')->nullable()->after('discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_type',
                'payment_terms',
                'place_of_supply',
                'billing_address',
                'consignee_name',
                'consignee_address',
                'sac_code',
                'freight_amount',
                'fuel_surcharge',
                'handling_charges',
                'insurance_charges',
                'discount_amount',
                'notes',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('delivery_proofs', function (Blueprint $table) {
            $table->dateTime('otp_generated_at')->nullable()->after('otp_code');
            $table->dateTime('otp_expires_at')->nullable()->after('otp_generated_at');
            $table->dateTime('otp_verified_at')->nullable()->after('otp_verified');
            $table->unsignedSmallInteger('otp_attempts')->default(0)->after('otp_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_proofs', function (Blueprint $table) {
            $table->dropColumn(['otp_generated_at', 'otp_expires_at', 'otp_verified_at', 'otp_attempts']);
        });
    }
};

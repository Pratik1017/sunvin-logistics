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
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone_number')->unique();
            $table->string('email')->unique();
            $table->text('address');
            $table->string('city');
            $table->string('aadhar_number')->unique();
            $table->string('driving_license_number')->unique();
            $table->enum('vehicle_type', ['Bike', 'Scooter', 'Cycle', 'Auto', 'Car'])->default('Bike');
            $table->string('vehicle_number')->unique();
            $table->date('joining_date');
            $table->string('assigned_hub')->nullable();
            $table->string('assigned_area')->nullable();
            $table->enum('status', ['Pending Verification', 'Approved', 'Rejected', 'Active', 'Inactive'])->default('Pending Verification');
            $table->string('profile_photo_path')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};

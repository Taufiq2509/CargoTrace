<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number')->unique(); // e.g. CGT-2026-00001

            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->restrictOnDelete();
            $table->foreignId('origin_location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('destination_location_id')->constrained('locations')->restrictOnDelete();

            $table->string('cargo_type');
            $table->decimal('weight_kg', 10, 2)->nullable();
            $table->decimal('volume_cbm', 10, 2)->nullable();

            $table->dateTime('expected_departure');
            $table->dateTime('expected_arrival');
            $table->dateTime('estimated_arrival')->nullable(); // recalculated by EtaService

            // Shipment lifecycle. CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
            // CANCELLED is a side-branch allowed only from non-terminal states.
            $table->enum('current_status', [
                'CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED',
            ])->default('CREATED');

            $table->boolean('is_delayed')->default(false);
            $table->integer('delay_minutes')->default(0);
            $table->string('delay_severity')->nullable(); // LOW | MEDIUM | HIGH

            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('current_status');
            $table->index('customer_id');
            $table->index('carrier_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (!Schema::hasColumn('shipments', 'transport_mode')) {
                $table->string('transport_mode')->default('SEA')->after('cargo_type');
            }
            if (!Schema::hasColumn('shipments', 'cargo_category')) {
                $table->string('cargo_category')->default('AUTOMOTIVE')->after('transport_mode');
            }
            if (!Schema::hasColumn('shipments', 'vehicle_identifier')) {
                $table->string('vehicle_identifier')->nullable()->after('cargo_category');
            }
        });

        Schema::table('carriers', function (Blueprint $table) {
            if (!Schema::hasColumn('carriers', 'transport_mode')) {
                $table->string('transport_mode')->default('SEA')->after('code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['transport_mode', 'cargo_category', 'vehicle_identifier']);
        });

        Schema::table('carriers', function (Blueprint $table) {
            $table->dropColumn(['transport_mode']);
        });
    }
};

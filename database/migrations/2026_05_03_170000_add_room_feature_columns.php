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
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('room_type')->default('room')->after('house_id');
            $table->boolean('has_kitchen')->default(false)->after('room_type');
            $table->boolean('has_cr')->default(false)->after('has_kitchen');
            $table->boolean('has_wifi')->default(false)->after('has_cr');
            $table->boolean('water_included')->default(false)->after('has_wifi');
            $table->boolean('ormeco_included')->default(false)->after('water_included');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn([
                'room_type',
                'has_kitchen',
                'has_cr',
                'has_wifi',
                'water_included',
                'ormeco_included',
            ]);
        });
    }
};

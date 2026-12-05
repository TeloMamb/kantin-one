<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canteen_relocations', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Kantin yang direlokasi
            $table->foreignUuid('canteen_id')
                ->nullable()
                ->constrained('canteens')
                ->nullOnDelete();

            $table->string('canteen_code', 30);
            $table->string('canteen_name', 255);

            // Lokasi sebelumnya
            $table->foreignUuid('old_building_id')
                ->nullable()
                ->constrained('buildings')
                ->nullOnDelete();

            $table->string('old_building_name', 255)->nullable();

            $table->foreignUuid('old_floor_id')
                ->nullable()
                ->constrained('floors')
                ->nullOnDelete();

            $table->string('old_floor_name', 255)->nullable();

            // Lokasi tujuan
            $table->foreignUuid('new_building_id')
                ->nullable()
                ->constrained('buildings')
                ->nullOnDelete();

            $table->string('new_building_name', 255);

            $table->foreignUuid('new_floor_id')
                ->nullable()
                ->constrained('floors')
                ->nullOnDelete();

            $table->string('new_floor_name', 255);

            // Admin yang melakukan relokasi
            $table->foreignUuid('relocated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('relocated_by_name', 255);

            $table->timestamps();

            $table->index(['canteen_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canteen_relocations');
    }
};

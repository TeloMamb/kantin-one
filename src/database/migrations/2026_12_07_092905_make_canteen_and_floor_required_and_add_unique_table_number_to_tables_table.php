<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            $table->foreignUuid('canteen_id')
                ->nullable(false)
                ->change();

            $table->foreignUuid('floor_id')
                ->nullable(false)
                ->change();

            $table->unique(
                ['canteen_id', 'table_number'],
                'tables_canteen_table_number_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            $table->dropUnique('tables_canteen_table_number_unique');

            $table->foreignUuid('canteen_id')
                ->nullable()
                ->change();

            $table->foreignUuid('floor_id')
                ->nullable()
                ->change();
        });
    }
};
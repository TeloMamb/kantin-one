
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('canteens', function (Blueprint $table) {
            $table->foreignUuid('building_id')
                ->nullable()
                ->after('name')
                ->constrained('buildings')
                ->nullOnDelete();

            $table->foreignUuid('floor_id')
                ->nullable()
                ->after('building_id')
                ->constrained('floors')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('canteens', function (Blueprint $table) {
            $table->dropForeign(['floor_id']);
            $table->dropForeign(['building_id']);

            $table->dropColumn(['floor_id', 'building_id']);
        });
    }
};

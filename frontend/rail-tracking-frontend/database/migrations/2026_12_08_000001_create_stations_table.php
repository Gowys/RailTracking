<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stations')) {
            return;
        }

        Schema::create('stations', function (Blueprint $table) {
            $table->string('StationCode', 10)->primary();
            $table->string('StationName', 100);
            $table->double('Latitude');
            $table->double('Longitude');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Existing SQL imports may predate this migration; do not drop their station data.
    }
};

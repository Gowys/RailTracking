<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('trains')) {
            return;
        }

        Schema::create('trains', function (Blueprint $table) {
            $table->string('TrainNumber', 20)->primary();
            $table->string('TrainName', 100);
            $table->longText('Route');
            $table->string('Status')->default('Menunggu Konfirmasi');
            $table->double('Latitude')->default(0);
            $table->double('Longitude')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Existing SQL imports may predate this migration; do not drop their train data.
    }
};

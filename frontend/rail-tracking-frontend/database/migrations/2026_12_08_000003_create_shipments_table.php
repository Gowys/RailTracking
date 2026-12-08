<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shipments')) {
            return;
        }

        Schema::create('shipments', function (Blueprint $table) {
            $table->string('TransactionNumber', 50)->primary();
            $table->string('SenderName', 100);
            $table->string('SenderAddress');
            $table->string('SenderPhone', 20);
            $table->string('OriginStation', 100);
            $table->string('DestinationStation', 100);
            $table->string('ItemType', 100);
            $table->string('ItemName', 100);
            $table->integer('Quantity');
            $table->decimal('Weight', 10, 2);
            $table->timestamps();
            $table->string('ReceiverName', 100);
            $table->string('ReceiverAddress');
            $table->string('ReceiverPhone', 20);
            $table->string('TrainNumber', 50)->nullable();
        });
    }

    public function down(): void
    {
        // Existing SQL imports may predate this migration; do not drop customer shipment data.
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'shipments';
    protected $primaryKey = 'TransactionNumber';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'TransactionNumber', 'SenderName', 'SenderAddress', 'SenderPhone',
        'OriginStation', 'DestinationStation', 'ItemType', 'ItemName',
        'Quantity', 'Weight', 'ReceiverName', 'ReceiverAddress', 'ReceiverPhone', 'TrainNumber',
    ];

    protected $casts = [
        'Quantity' => 'integer',
        'Weight' => 'decimal:2',
    ];
}

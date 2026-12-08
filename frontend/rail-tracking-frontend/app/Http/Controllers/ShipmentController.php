<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Station;
use App\Models\Train;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function show(string $transactionNumber): View
    {
        $shipment = Shipment::query()->findOrFail(strtoupper($transactionNumber));
        $train = $shipment->TrainNumber
            ? Train::query()->find($shipment->TrainNumber)
            : null;

        $origin = $this->stationName($shipment->OriginStation);
        $destination = $this->stationName($shipment->DestinationStation);
        $trainStatus = trim((string) ($train?->Status ?? ''));

        return view('shipment-tracking', [
            'shipment' => $shipment,
            'train' => $train,
            'origin' => $origin,
            'destination' => $destination,
            'status' => $trainStatus !== '' ? $trainStatus : 'Menunggu penetapan kereta',
        ]);
    }

    private function stationName(?string $station): string
    {
        if (!$station) {
            return 'Belum tersedia';
        }

        $record = Station::query()
            ->where('StationCode', $station)
            ->orWhere('StationName', $station)
            ->first();

        return $record?->StationName ?? $station;
    }
}

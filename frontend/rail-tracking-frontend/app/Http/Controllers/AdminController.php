<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Station;
use App\Models\Train;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'trainCount' => Train::query()->count(),
            'stationCount' => Station::query()->count(),
            'shipmentCount' => Shipment::query()->count(),
            'inTransitCount' => Train::query()->where('Status', 'Dalam Perjalanan')->count(),
            'trains' => Train::query()->orderBy('TrainNumber')->get(),
            'shipments' => Shipment::query()->orderByDesc('created_at')->limit(6)->get(),
        ]);
    }

    public function trains(): View
    {
        return view('admin.trains', [
            'trains' => Train::query()->orderBy('TrainNumber')->get(),
            'statuses' => ['Menunggu Konfirmasi', 'Dalam Perjalanan', 'Sampai Tujuan'],
        ]);
    }

    public function updateTrain(Request $request, string $trainNumber): RedirectResponse
    {
        $validated = $request->validate([
            'Status' => ['required', 'in:Menunggu Konfirmasi,Dalam Perjalanan,Sampai Tujuan'],
            'Latitude' => ['nullable', 'required_with:Longitude', 'numeric', 'between:-90,90'],
            'Longitude' => ['nullable', 'required_with:Latitude', 'numeric', 'between:-180,180'],
        ]);

        $train = Train::query()->findOrFail(strtoupper($trainNumber));
        $train->Status = $validated['Status'];
        if (isset($validated['Latitude'], $validated['Longitude'])) {
            $train->Latitude = $validated['Latitude'];
            $train->Longitude = $validated['Longitude'];
        }
        $train->save();

        return back()->with('status', "Data {$train->TrainNumber} berhasil diperbarui.");
    }

    public function stations(): View
    {
        return view('admin.stations', [
            'stations' => Station::query()->orderBy('StationName')->get(),
        ]);
    }

    public function shipments(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $shipments = Shipment::query()
            ->when($query !== '', fn ($builder) => $builder->where(function ($builder) use ($query) {
                $builder->where('TransactionNumber', 'like', "%{$query}%")
                    ->orWhere('TrainNumber', 'like', "%{$query}%")
                    ->orWhere('OriginStation', 'like', "%{$query}%")
                    ->orWhere('DestinationStation', 'like', "%{$query}%");
            }))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.shipments', [
            'shipments' => $shipments,
        ]);
    }
}

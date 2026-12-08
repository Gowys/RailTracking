<?php
// app/Http/Controllers/TrainController.php
namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\Train;
use Illuminate\Support\Facades\Http;

class TrainController extends Controller
{
    // Menampilkan halaman tracking dengan nomor KA
    public function showTracking($trainNumber)
    {
        $train = Train::query()->findOrFail(strtoupper($trainNumber));

        return view('tracking', [
            'trainNumber' => $train->TrainNumber,
            'train' => $train,
        ]);
    }

    // Mendapatkan rute kereta berdasarkan nomor KA
    public function getRoute($trainNumber)
    {
        // Ambil rute dari tabel trains berdasarkan trainNumber
        $train = Train::where('TrainNumber', strtoupper($trainNumber))->first();

        if ($train) {
            $stationCodes = is_array($train->Route)
                ? $train->Route
                : explode(',', (string) $train->Route);
            $stationCodes = array_values(array_filter(array_map(
                static fn ($code) => strtoupper(trim($code)),
                $stationCodes
            )));
            $stations = Station::whereIn('StationCode', $stationCodes)
                ->get(['StationCode', 'StationName', 'Latitude', 'Longitude'])
                ->keyBy('StationCode');

            return response()->json(collect($stationCodes)
                ->map(fn ($code) => $stations->get($code))
                ->filter()
                ->map(fn ($station) => [
                    'stationCode' => $station->StationCode,
                    'stationName' => $station->StationName,
                    'latitude' => (float) $station->Latitude,
                    'longitude' => (float) $station->Longitude,
                ])->values());
        }

        return response()->json(['message' => 'Nomor kereta belum terdaftar.'], 404);
    }

    // Proxy feed posisi operasional tanpa membocorkan kredensial API ke browser.
    public function getLocation(string $trainNumber)
    {
        $urlTemplate = config('services.rail_gps.location_url');

        if (!$urlTemplate) {
            if (config('services.rail_gps.demo')) {
                return $this->getDemoLocation($trainNumber);
            }

            $train = Train::query()->find(strtoupper($trainNumber));
            if ($train && $this->hasValidCoordinates($train->Latitude, $train->Longitude)) {
                return response()->json([
                    'trainNumber' => strtoupper($trainNumber),
                    'latitude' => (float) $train->Latitude,
                    'longitude' => (float) $train->Longitude,
                    'observedAt' => $train->updated_at?->toIso8601String(),
                    'provider' => 'Koordinat tersimpan di database',
                    'source' => 'database',
                    'live' => false,
                    'simulated' => false,
                ]);
            }

            return response()->json(['message' => 'Feed posisi operasional belum dikonfigurasi dan koordinat tersimpan tidak tersedia.'], 503);
        }

        $url = str_replace('{trainNumber}', rawurlencode(strtoupper($trainNumber)), $urlTemplate);
        $request = Http::acceptJson()->connectTimeout(3)->timeout(8);
        $token = config('services.rail_gps.token');
        if ($token) {
            $request = $request->withToken($token);
        }
        $apiKey = config('services.rail_gps.api_key');
        if ($apiKey) {
            $request = $request->withHeader(config('services.rail_gps.api_key_header', 'X-API-Key'), $apiKey);
        }

        try {
            $upstream = $request->get($url);
            if (!$upstream->successful()) {
                return response()->json(['message' => 'Feed posisi operasional tidak tersedia.'], 502);
            }

            $payload = $upstream->json();
            // Supports flat responses and the research mock envelope: { data: [{ latitude, longitude }] }.
            $record = data_get($payload, 'data.0', data_get($payload, 'data', $payload));
            $latitude = data_get($record, 'latitude', data_get($record, 'Latitude'));
            $longitude = data_get($record, 'longitude', data_get($record, 'Longitude'));

            if (!is_numeric($latitude) || !is_numeric($longitude)
                || $latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
                return response()->json(['message' => 'Feed mengirim koordinat yang tidak valid.'], 502);
            }

            return response()->json([
                'trainNumber' => strtoupper($trainNumber),
                'latitude' => (float) $latitude,
                'longitude' => (float) $longitude,
                'observedAt' => data_get($record, 'timestamp', data_get($record, 'observedAt', data_get($payload, 'timestamp'))),
                'provider' => data_get($payload, 'provider', 'Feed operasional'),
                'source' => 'gps_feed',
                'live' => true,
                'simulated' => false,
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json(['message' => 'Feed posisi operasional tidak dapat dihubungi.'], 502);
        }
    }

    private function hasValidCoordinates(mixed $latitude, mixed $longitude): bool
    {
        return is_numeric($latitude) && is_numeric($longitude)
            && (float) $latitude >= -90 && (float) $latitude <= 90
            && (float) $longitude >= -180 && (float) $longitude <= 180
            && !((float) $latitude === 0.0 && (float) $longitude === 0.0);
    }

    private function getDemoLocation(string $trainNumber)
    {
        $train = Train::where('TrainNumber', strtoupper($trainNumber))->first();
        if (!$train) {
            return response()->json(['message' => 'Nomor kereta belum terdaftar.'], 404);
        }

        $codes = is_array($train->Route) ? $train->Route : explode(',', (string) $train->Route);
        $codes = array_values(array_filter(array_map(static fn ($code) => strtoupper(trim($code)), $codes)));
        $stations = Station::whereIn('StationCode', $codes)->get()->keyBy('StationCode');
        $points = collect($codes)->map(fn ($code) => $stations->get($code))
            ->filter(fn ($station) => $station && is_numeric($station->Latitude) && is_numeric($station->Longitude))
            ->map(fn ($station) => [(float) $station->Latitude, (float) $station->Longitude])
            ->values();

        if ($points->count() < 2) {
            return response()->json(['message' => 'Simulasi memerlukan setidaknya dua stasiun dengan koordinat.'], 422);
        }

        // A one-hour illustrative loop along the registered station route; it is not a real GPS signal.
        $progress = (now()->timestamp % 3600) / 3600 * ($points->count() - 1);
        $segment = min((int) floor($progress), $points->count() - 2);
        $fraction = $progress - $segment;
        $start = $points[$segment];
        $end = $points[$segment + 1];

        return response()->json([
            'trainNumber' => strtoupper($trainNumber),
            'latitude' => $start[0] + ($end[0] - $start[0]) * $fraction,
            'longitude' => $start[1] + ($end[1] - $start[1]) * $fraction,
            'observedAt' => now()->toIso8601String(),
            'provider' => 'Simulasi demo',
            'source' => 'simulation',
            'live' => false,
            'simulated' => true,
        ]);
    }
}

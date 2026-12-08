<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Models\Train;

class HomeController extends Controller
{
    // Menampilkan form home
    public function index()
    {
        return view('home');
    }

    // Menangani submit form
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trackingCode' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9-]+$/'],
        ]);
        $trackingCode = strtoupper(trim($validated['trackingCode']));

        if (Shipment::where('TransactionNumber', $trackingCode)->exists()) {
            return redirect()->route('shipment.show', ['transactionNumber' => $trackingCode]);
        }

        if (Train::where('TrainNumber', $trackingCode)->exists()) {
            return redirect()->route('tracking', ['trainNumber' => $trackingCode]);
        }

        return back()->withInput()->withErrors([
            'trackingCode' => 'Nomor resi atau kereta tidak ditemukan. Periksa kembali nomor yang dimasukkan.',
        ]);
    }
}

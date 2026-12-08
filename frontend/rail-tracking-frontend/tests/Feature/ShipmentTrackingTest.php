<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\Train;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_code_search_finds_a_shipment(): void
    {
        Shipment::query()->create([
            'TransactionNumber' => 'TRNSCRG001',
            'SenderName' => 'Pengirim Uji',
            'SenderAddress' => 'Alamat uji',
            'SenderPhone' => '0000000000',
            'OriginStation' => 'BDO',
            'DestinationStation' => 'CMI',
            'ItemType' => 'Dokumen',
            'ItemName' => 'Dokumen uji',
            'Quantity' => 1,
            'Weight' => 1,
            'ReceiverName' => 'Penerima Uji',
            'ReceiverAddress' => 'Alamat uji',
            'ReceiverPhone' => '0000000000',
            'TrainNumber' => null,
        ]);

        $this->post('/home', ['trackingCode' => 'trnscrg001'])
            ->assertRedirect(route('shipment.show', 'TRNSCRG001'));

        $this->get('/tracking/resi/TRNSCRG001')
            ->assertOk()
            ->assertSee('Informasi kiriman')
            ->assertSee('Kereta belum ditetapkan');
    }

    public function test_customer_can_open_station_directory(): void
    {
        $this->get('/stations')
            ->assertOk()
            ->assertSee('Daftar stasiun');
    }

    public function test_train_route_page_renders_route_information(): void
    {
        Train::query()->create([
            'TrainNumber' => 'KA123',
            'TrainName' => 'Papandayan',
            'Route' => 'BDO,CMI',
            'Status' => 'Dalam Perjalanan',
        ]);

        $this->get('/tracking/KA123')
            ->assertOk()
            ->assertSee('RUTE KERETA')
            ->assertSee('Stasiun yang dilalui')
            ->assertSee('Status tercatat: Dalam Perjalanan');
    }
}

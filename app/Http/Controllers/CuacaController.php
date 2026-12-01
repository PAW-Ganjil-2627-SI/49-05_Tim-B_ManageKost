<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        // ambil data dari API BMKG
        $response = Http::get('https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=32.04.12.2005');
        $json = $response->json();

        // pisahkan data lokasi dan cuaca
        $lokasi = $json['lokasi'];
        $cuaca = $json['data'][0]['cuaca'];

        // kirim ke view
        return view('cuaca', [
            'lokasi' => $lokasi,
            'cuaca' => $cuaca,
        ]);
    }
}
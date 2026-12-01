<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;


class EksternalDataController extends Controller
{
   public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
        $json = $response->json() ?? [];

        $data1  = count($json);
        $daftar = $json;

        return view('eksternal-data', compact('data1', 'daftar'));
    }
}
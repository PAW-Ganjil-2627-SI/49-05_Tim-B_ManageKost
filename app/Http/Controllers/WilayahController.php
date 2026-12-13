<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function index()
    {
        $response = Http::withoutVerifying()
            ->withOptions([
                'force_ip_resolve' => 'v4',
            ])
            ->connectTimeout(15)
            ->timeout(20)
            ->retry(2, 500)
            ->get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');

        $json = $response->json();

        return view('wilayah', compact('json'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PembangunanController extends Controller
{
    private function token()
    {
        return session('token');
    }

    public function index(Request $request)
    {
        // Fetch data pembangunan dari Express API
        $response = Http::get(env('EXPRESS_API') . '/pembangunan');
        
        if ($response->successful()) {
            $pembangunan = $response->json();
        } else {
            $pembangunan = [];
        }

        return view('pembangunan.index', compact('pembangunan'));
    }

    public function show($id)
    {
        // Fetch satu data pembangunan by ID
        $response = Http::get(env('EXPRESS_API') . "/pembangunan/{$id}");

        if ($response->successful()) {
            $proyek = $response->json();
            return view('pembangunan.show', compact('proyek'));
        }

        abort(404, 'Proyek Pembangunan tidak ditemukan');
    }
}

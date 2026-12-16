<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;

class PublicLapanganController extends Controller
{
    public function index()
    {
        return view('public.home');
    }

    public function daftar()
    {
        $lapangans = Lapangan::latest()->get();

        return view('public.lapangan', compact('lapangans'));
    }

    public function show($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        return view('public.detail', compact('lapangan'));
    }
}
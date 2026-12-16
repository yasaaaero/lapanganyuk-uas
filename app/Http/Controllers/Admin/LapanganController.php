<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();

        return view('admin.lapangans.index', compact('lapangans'));
    }

    public function create()
    {
        return view('admin.lapangans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_lapangan' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['gambar'] = $request->file('gambar')->store('lapangan', 'public');

        Lapangan::create($validated);

        return redirect()->route('admin.lapangans.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangans.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_lapangan' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($lapangan->gambar);

            $validated['gambar'] = $request->file('gambar')->store('lapangan', 'public');
        }

        $lapangan->update($validated);

        return redirect()->route('admin.lapangans.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        Storage::disk('public')->delete($lapangan->gambar);

        $lapangan->delete();

        return redirect()->route('admin.lapangans.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $lapangans = Lapangan::orderBy('id_lapangan', 'asc')->get();

        $pdf = Pdf::loadView('admin.lapangans.pdf', compact('lapangans'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-lapangan.pdf');
    }
}
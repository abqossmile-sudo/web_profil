<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aktivitas;

class AktivitasController extends Controller
{
    function index() {
        $data = Aktivitas::oldest()->get();
        return view('aktivitas.index', compact('data'));
    }
    public function create()
    {
        return view('aktivitas.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|in:0,1'
        ]);

        Aktivitas::create($request->all());

        return redirect()->route('aktivitas.index')
            ->with('success', 'Aktivitas sukses ditambahkan.');
    }
    public function edit(Aktivitas $aktivitas)
    {
        return view('aktivitas.edit', compact('aktivitas'));
    }
    public function update(Request $request, Aktivitas $aktivitas)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal'=>'required|date',
            'status'=>'required|in:0,1'
            
        ]);

        $aktivitas->update($request->all());

        return redirect()->route('aktivitas.index')
            ->with('success', 'Aktivitas sukses diperbarui.');
    }
    public function destroy(Aktivitas $aktivitas)
    {
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')
            ->with('success', 'Aktivitas suskes dihapus.');
    }
}

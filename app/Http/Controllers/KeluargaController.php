<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keluarga;

class KeluargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keluargas = Keluarga::withCount('penduduks')->paginate(5);
        return view('keluarga.index', compact('keluargas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('keluarga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kk' => 'required|unique:keluargas',
            'alamat' => 'required'
        ]);

        Keluarga::create($request->all());

        return redirect()->route('keluarga.index')
            ->with('success','Keluarga berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Keluarga $keluarga)
    {
        // Eager loading anggota keluarga
        $keluarga->load('penduduks');

        return view('keluarga.show', compact('keluarga'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Keluarga $keluarga)
    {
        return view('keluarga.edit', compact('keluarga'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Keluarga $keluarga)
    {
        $request->validate([
            'no_kk' => 'required|unique:keluargas,no_kk,' . $keluarga->id,
            'alamat' => 'required'
        ]);

        $keluarga->update($request->all());

        return redirect()->route('keluarga.index')
            ->with('success','Data keluarga berhasil diupdate');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Keluarga $keluarga)
    {
        // Jangan hapus kalau masih ada anggota
        if ($keluarga->penduduks()->count() > 0) {
            return back()->with('error',
                'Tidak bisa menghapus keluarga yang masih memiliki anggota');
        }

        $keluarga->delete();

        return back()->with('success','Data keluarga berhasil dihapus');
    }

}

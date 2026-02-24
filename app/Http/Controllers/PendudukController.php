<?php

namespace App\Http\Controllers;
use App\Models\Penduduk;
use App\Models\Keluarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class PendudukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Log::info('Mengakses halaman penduduk');

        $query = Penduduk::with('keluarga');

        // Algoritma pencarian
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('nik', $request->search);
        }

        // Sorting dinamis
        $sort = $request->sort ?? 'nama';
        $direction = $request->direction ?? 'asc';

        $penduduk = $query->orderBy($sort, $direction)
                        ->paginate(5)
                        ->withQueryString();

        return view('penduduk.index', compact('penduduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $keluargas = Keluarga::all();
        return view('penduduk.create', compact('keluargas'));
    }

  
    // Method STORE (Upload + Logging + Alert)
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:penduduks',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'keluarga_id' => 'required|exists:keluargas,id',
        ]);

        try {

            $data = $request->except('foto');

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')
                                        ->store('penduduk', 'public');
            }

            Penduduk::create($data);

            return redirect()->route('penduduk.index')
                ->with('success', 'Data berhasil disimpan');

        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Penduduk $penduduk)
    {
        return view('penduduk.show', compact('penduduk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penduduk $penduduk)
        {
            $keluargas = Keluarga::all();
            return view('penduduk.edit', compact('penduduk','keluargas'));
        }


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Penduduk $penduduk)
    {
        $request->validate([
            'nik' => 'required|unique:penduduks,nik,' . $penduduk->id,
            'nama' => 'required'
        ]);

        try {
            $data = $request->all();

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')
                                        ->store('penduduk', 'public');
            }

            $penduduk->update($data);

            return redirect()->route('penduduk.index')
                ->with('success', 'Data berhasil diupdate');

        } catch (\Exception $e) {

            Log::error('Gagal update: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kesalahan');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penduduk $penduduk)
    {
        try {
            $penduduk->delete();

            return back()->with('success', 'Data berhasil dihapus');

        } catch (\Exception $e) {

            Log::error('Gagal hapus: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kesalahan');
        }
    }

}

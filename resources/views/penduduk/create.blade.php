<x-app-layout>
@include('layouts.navigation')
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded p-6">

                <h3 class="text-xl font-semibold mb-4">
                    Tambah Data Penduduk
                </h3>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penduduk.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf
                    <div>
                        <label class="block mb-1 font-medium">No Kartu Keluarga</label>
                        <select name="keluarga_id" class="w-full border rounded px-3 py-2">
                            <option value="">-- Pilih Keluarga --</option>
                            @foreach($keluargas as $keluarga)
                                <option value="{{ $keluarga->id }}">
                                    {{ $keluarga->no_kk }} - {{ $keluarga->alamat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">NIK</label>
                        <input type="text" name="nik"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Nama</label>
                        <input type="text" name="nama"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Jenis Kelamin</label>
                        <select name="jenis_kelamin"
                                class="w-full border rounded px-3 py-2">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Alamat</label>
                        <textarea name="alamat"
                                  class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Foto</label>
                        <input type="file" name="foto"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="flex gap-3 pt-4">
                       <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
                            Simpan
                        </button>

                        <a href="{{ route('penduduk.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>

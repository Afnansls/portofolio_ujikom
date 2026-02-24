<x-app-layout>
@include('layouts.navigation')
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded p-6">

                <h3 class="text-xl font-semibold mb-6">
                    Edit Data Penduduk
                </h3>

                {{-- Error Validasi --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penduduk.update',$penduduk->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-4">

                    @csrf
                    @method('PUT')
                        <div>
                            <label class="block mb-1 font-medium">No Kartu Keluarga</label>
                            <select name="keluarga_id" class="w-full border rounded px-3 py-2">
                                @foreach($keluargas as $keluarga)
                                    <option value="{{ $keluarga->id }}"
                                        {{ $penduduk->keluarga_id == $keluarga->id ? 'selected' : '' }}>
                                        {{ $keluarga->no_kk }} - {{ $keluarga->alamat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    <div>
                        <label class="block mb-1 font-medium">NIK</label>
                        <input type="text"
                               name="nik"
                               value="{{ old('nik',$penduduk->nik) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Nama</label>
                        <input type="text"
                               name="nama"
                               value="{{ old('nama',$penduduk->nama) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Jenis Kelamin</label>
                        <select name="jenis_kelamin"
                                class="w-full border rounded px-3 py-2">
                            <option value="L" {{ $penduduk->jenis_kelamin == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ $penduduk->jenis_kelamin == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Tanggal Lahir</label>
                        <input type="date"
                               name="tanggal_lahir"
                               value="{{ old('tanggal_lahir',$penduduk->tanggal_lahir) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Alamat</label>
                        <textarea name="alamat"
                                  class="w-full border rounded px-3 py-2">{{ old('alamat',$penduduk->alamat) }}</textarea>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Foto (Upload jika ingin ganti)</label>
                        <input type="file"
                               name="foto"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    {{-- Preview Foto Lama --}}
                    @if($penduduk->foto)
                        <div class="mt-3">
                            <p class="font-medium mb-2">Foto Lama:</p>
                            <img src="{{ asset('storage/'.$penduduk->foto) }}"
                                 class="rounded shadow"
                                 width="120">
                        </div>
                    @endif

                    <div class="flex gap-3 pt-4">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
                            Update
                        </button>

                        <a href="{{ route('penduduk.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded shadow">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>

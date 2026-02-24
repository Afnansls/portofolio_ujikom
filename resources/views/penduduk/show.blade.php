<x-app-layout>
@include('layouts.navigation')
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded p-6">

                <h3 class="text-xl font-semibold mb-6">
                    Detail Data Penduduk
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- FOTO -->
                    <div class="text-center">
                        @if($penduduk->foto)
                            <img src="{{ asset('storage/'.$penduduk->foto) }}"
                                 class="rounded shadow mx-auto"
                                 width="200">
                        @else
                            <p class="text-gray-500">Tidak ada foto</p>
                        @endif
                    </div>

                    <!-- DATA -->
                    <div class="md:col-span-2">

                        <table class="w-full border text-gray-900">
                            <tr class="border">
                                <th class="p-3 text-left w-40 bg-gray-100">NO.KK</th>
                                <td class="p-3 border">{{ $penduduk->keluarga?->no_kk ?? '-' }}</td>
                            </tr>
                            <tr class="border">
                                <th class="p-3 text-left w-40 bg-gray-100">NIK</th>
                                <td class="p-3 border">{{ $penduduk->nik }}</td>
                            </tr>

                            <tr class="border">
                                <th class="p-3 text-left bg-gray-100">Nama</th>
                                <td class="p-3 border">{{ $penduduk->nama }}</td>
                            </tr>

                            <tr class="border">
                                <th class="p-3 text-left bg-gray-100">Jenis Kelamin</th>
                                <td class="p-3 border">{{ $penduduk->jenis_kelamin }}</td>
                            </tr>

                            <tr class="border">
                                <th class="p-3 text-left bg-gray-100">Tanggal Lahir</th>
                                <td class="p-3 border">{{ $penduduk->tanggal_lahir }}</td>
                            </tr>

                            <tr class="border">
                                <th class="p-3 text-left bg-gray-100">Umur</th>
                                <td class="p-3 border">{{ $penduduk->umur }} Tahun</td>
                            </tr>

                            <tr class="border">
                                <th class="p-3 text-left bg-gray-100">Alamat</th>
                                <td class="p-3 border">{{ $penduduk->alamat }}</td>
                            </tr>
                        </table>

                        <div class="mt-6">
                            <a href="{{ route('penduduk.index') }}"
                               class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded">
                                Kembali
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>

<x-app-layout>
@include('layouts.navigation')
<div class="py-10">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-lg rounded-xl p-8">

            <h3 class="text-2xl font-bold mb-6 text-center">
                Detail Data Keluarga
            </h3>

            <!-- Informasi Keluarga -->
            <div class="mb-6">
                <p><strong>No KK:</strong> {{ $keluarga->no_kk }}</p>
                <p><strong>Alamat:</strong> {{ $keluarga->alamat }}</p>
                <p><strong>Jumlah Anggota:</strong> 
                    {{ $keluarga->penduduks->count() }}
                </p>
            </div>

            <hr class="my-4">

            <h4 class="text-lg font-semibold mb-3">
                Daftar Anggota Keluarga
            </h4>

            @if($keluarga->penduduks->count() > 0)
                <table class="w-full border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">NIK</th>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Jenis Kelamin</th>
                            <th class="p-2 border">Umur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($keluarga->penduduks as $anggota)
                        <tr class="text-center hover:bg-gray-50">
                            <td class="p-2 border">{{ $anggota->nik }}</td>
                            <td class="p-2 border">{{ $anggota->nama }}</td>
                            <td class="p-2 border">{{ $anggota->jenis_kelamin }}</td>
                            <td class="p-2 border">{{ $anggota->umur }} Tahun</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500">Belum ada anggota keluarga.</p>
            @endif

            <div class="mt-6 text-center">
                <a href="{{ route('keluarga.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                    Kembali
                </a>
            </div>

        </div>

    </div>
</div>

</x-app-layout>

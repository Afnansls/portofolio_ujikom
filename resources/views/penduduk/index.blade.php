<x-app-layout>
@include('layouts.navigation')
    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h3 class="text-xl font-semibold mb-4">Data Penduduk</h3>

            @if(session('success'))
            <div 
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 4000)"
                x-show="show"
                x-transition
                class="bg-green-100 text-green-700 p-3 rounded mb-3"
            >
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div 
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 4000)"
                x-show="show"
                x-transition
                class="bg-red-100 text-red-700 p-3 rounded mb-3"
            >
                {{ session('error') }}
            </div>
            @endif


            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="search"
                       class="border rounded px-3 py-2"
                       placeholder="Cari nama/NIK">
                <button class="bg-blue-500 text-white px-4 py-2 rounded">
                    Cari
                </button>
            </form>

            <a href="{{ route('penduduk.create') }}"
               class="bg-green-500 text-white px-4 py-2 rounded mb-3 inline-block">
                Tambah
            </a>

            <div class="bg-white shadow rounded p-4">

                <table class="w-full border">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-2 border">NIK</th>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Umur</th>
                            <th class="p-2 border">No KK</th>
                            <th class="p-2 border">Foto</th>
                            <th class="p-2 border">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($penduduk as $item)
                        <tr>
                            <td class="p-3 border text-center">{{ $item->nik }}</td>
                            <td class="p-3 border text-center">{{ $item->nama }}</td>
                            <td class="p-3 border text-center">{{ $item->umur }} Tahun</td>
                            <td class="p-3 border text-center">
                                {{ $item->keluarga->no_kk ?? '-' }}
                            </td>
                            <td class="p-3 border text-center">
                                @if($item->foto)
                                    <img src="{{ asset('storage/'.$item->foto) }}" width="70">
                                @endif
                            </td>
                            <td class="p-3 border text-center">
                                <a href="{{ route('penduduk.show',$item->id) }}"
                                   class="bg-blue-500 text-white px-2 py-1 rounded text-sm">
                                    Detail
                                </a>

                                <a href="{{ route('penduduk.edit',$item->id) }}"
                                   class="bg-yellow-500 text-white px-2 py-1 rounded text-sm">
                                    Edit
                                </a>
                                @if(auth()->user()->role == 'admin')
                                <form action="{{ route('penduduk.destroy',$item->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-2 py-1 rounded text-sm">
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $penduduk->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>

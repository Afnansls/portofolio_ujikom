<x-app-layout>
@include('layouts.navigation')
<div class="py-10">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-lg rounded-xl p-8">

            <h3 class="text-2xl font-bold text-center mb-6">
                Data Keluarga
            </h3>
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


            <div class="flex justify-end mb-4">
                <a href="{{ route('keluarga.create') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                   Tambah Keluarga
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300 text-gray-800">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border text-center">No KK</th>
                            <th class="p-3 border text-center">Alamat</th>
                            <th class="p-3 border text-center">Jumlah Anggota</th>
                            <th class="p-3 border text-center">Aksi</th>

                        </tr>
                    </thead>

                    <tbody>
                        @foreach($keluargas as $item)
                        <tr class="hover:bg-gray-50 text-center">
                            <td class="p-3 border">{{ $item->no_kk }}</td>
                            <td class="p-3 border">{{ $item->alamat }}</td>
                            <td class="p-3 border font-semibold">
                                {{ $item->penduduks_count }}
                            </td>
                            <td class="p-3 border text-center">

                            <a href="{{ route('keluarga.show',$item->id) }}"
                              class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                Detail
                            </a>


                              <a href="{{ route('keluarga.edit',$item->id) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                  Edit
                              </a>
                              @if(auth()->user()->role == 'admin')
                              <form action="{{ route('keluarga.destroy',$item->id) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus keluarga ini?')">
                                  @csrf
                                  @method('DELETE')

                                  <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                      Hapus
                                  </button>
                              </form>
                              @endif  
                             </td>

                        </tr>
                        
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-center">
                {{ $keluargas->links() }}
            </div>

        </div>

    </div>
</div>

</x-app-layout>

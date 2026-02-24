<x-app-layout>
@include('layouts.navigation')
<div class="py-10">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow rounded-xl p-8">

            <h3 class="text-xl font-bold mb-6">
                Edit Data Keluarga
            </h3>

            <form method="POST"
                  action="{{ route('keluarga.update',$keluarga->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-1">No KK</label>
                    <input type="text"
                           name="no_kk"
                           value="{{ old('no_kk',$keluarga->no_kk) }}"
                           class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Alamat</label>
                    <textarea name="alamat"
                              class="w-full border rounded px-3 py-2">{{ old('alamat',$keluarga->alamat) }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Update
                    </button>

                    <a href="{{ route('keluarga.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </div>
</div>

</x-app-layout>

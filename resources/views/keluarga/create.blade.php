<x-app-layout>
@include('layouts.navigation')
<div class="py-6">
<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow rounded p-6">

<h3 class="text-xl font-semibold mb-4">Tambah Keluarga</h3>

<form method="POST" action="{{ route('keluarga.store') }}">
@csrf

<div class="mb-4">
    <label class="block mb-1">No KK</label>
    <input type="text" name="no_kk"
           class="w-full border rounded px-3 py-2">
</div>

<div class="mb-4">
    <label class="block mb-1">Alamat</label>
    <textarea name="alamat"
              class="w-full border rounded px-3 py-2"></textarea>
</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
    Simpan
</button>

</form>

</div>
</div>
</div>

</x-app-layout>

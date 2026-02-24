<x-app-layout>
@include('layouts.navigation')
<div class="py-10">
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-blue-500 text-white p-6 rounded-xl shadow text-center">
            <h4 class="text-lg font-semibold">Total Penduduk</h4>
            <p class="text-3xl font-bold mt-2">{{ $totalPenduduk }}</p>
        </div>

        <div class="bg-green-500 text-white p-6 rounded-xl shadow text-center">
            <h4 class="text-lg font-semibold">Total Keluarga</h4>
            <p class="text-3xl font-bold mt-2">{{ $totalKeluarga }}</p>
        </div>

        <div class="bg-indigo-500 text-white p-6 rounded-xl shadow text-center">
            <h4 class="text-lg font-semibold">Laki-laki</h4>
            <p class="text-3xl font-bold mt-2">{{ $laki }}</p>
        </div>

        <div class="bg-pink-500 text-white p-6 rounded-xl shadow text-center">
            <h4 class="text-lg font-semibold">Perempuan</h4>
            <p class="text-3xl font-bold mt-2">{{ $perempuan }}</p>
        </div>

    </div>

    <!-- Grafik -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xl font-semibold mb-4 text-center">
            Grafik Statistik Penduduk
        </h3>

        <canvas id="pendudukChart"></canvas>
    </div>

</div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('pendudukChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            label: 'Jumlah Penduduk',
            data: [{{ $laki }}, {{ $perempuan }}],
            backgroundColor: [
                'rgba(59,130,246,0.7)',
                'rgba(236,72,153,0.7)'
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

</x-app-layout>

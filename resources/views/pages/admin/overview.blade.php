@extends('layouts.main')

@section('title', 'Overview')

@section('content')
    @include('partials.nav-admin')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
        <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Overview</h1>
        <div class="flex flex-col lg:flex-row w-full gap-6">
            <!-- Workshop (lebih kecil) -->
            <div class="bg-white border border-amber-500 border-l-8 shadow-sm rounded-xl p-6 flex-[1]">
                <h1 class="font-jersey text-3xl text-[#1B211A] mb-4">Workshop</h1>

                <!-- Peserta -->
                <h2 class="text-sm font-semibold text-gray-600 mb-3">Peserta</h2>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-amber-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500">Total</p>
                        <p class="text-3xl font-bold text-amber-600">{{ $overview['workshop']['total'] }}</p>
                    </div>
                    <div class="bg-amber-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500">Baru</p>
                        <p class="text-3xl font-bold text-amber-600">{{ $overview['workshop']['today'] }}</p>
                    </div>
                </div>

                <!-- Status -->
                <h2 class="text-sm font-semibold text-gray-600 mb-3">Status</h2>
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-green-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-green-600">Verified</p>
                        <p class="text-xl font-bold text-green-600">{{ $overview['workshop']['status']['verified'] }}</p>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-orange-600">Pending</p>
                        <p class="text-xl font-bold text-orange-600">{{ $overview['workshop']['status']['pending'] }}</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-red-600">Revision</p>
                        <p class="text-xl font-bold text-red-600">{{ $overview['workshop']['status']['revision'] }}</p>
                    </div>
                </div>
            </div>

            <!-- WDC (lebih lebar) -->
            <div class="bg-white border border-purple-500 border-l-8 shadow-sm rounded-xl p-6 flex-[1.5]">
                <h1 class="font-jersey text-3xl text-[#1B211A] mb-4">WDC</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <!-- TIM -->
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600 mb-3">Tim</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-purple-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="text-3xl font-bold text-purple-600">{{ $overview['wdc']['total_team'] }}</p>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Baru</p>
                                <p class="text-3xl font-bold text-purple-600">{{ $overview['wdc']['today_team'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- PESERTA -->
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600 mb-3">Peserta</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-purple-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="text-3xl font-bold text-purple-600">{{ $overview['wdc']['total_member'] }}</p>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Baru</p>
                                <p class="text-3xl font-bold text-purple-600">{{ $overview['wdc']['today_member'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <h2 class="text-sm font-semibold text-gray-600 mb-3">Status</h2>
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-green-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-green-600">Verified</p>
                        <p class="text-xl font-bold text-green-600">{{ $overview['wdc']['status']['verified'] }}</p>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-orange-600">Pending</p>
                        <p class="text-xl font-bold text-orange-600">{{ $overview['wdc']['status']['pending'] }}</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-red-600">Revision</p>
                        <p class="text-xl font-bold text-red-600">{{ $overview['wdc']['status']['revision'] }}</p>
                    </div>
                </div>
            </div>

            <!-- MUC (lebih lebar) -->
            <div class="bg-white border border-blue-500 border-l-8 shadow-sm rounded-xl p-6 flex-[1.5]">
                <h1 class="font-jersey text-3xl text-[#1B211A] mb-4">MUC</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <!-- TIM -->
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600 mb-3">Tim</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $overview['muc']['total_team'] }}</p>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Baru</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $overview['muc']['today_team'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- PESERTA -->
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600 mb-3">Peserta</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $overview['muc']['total_member'] }}</p>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <p class="text-sm text-gray-500">Baru</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $overview['muc']['today_member'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <h2 class="text-sm font-semibold text-gray-600 mb-3">Status</h2>
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-green-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-green-600">Verified</p>
                        <p class="text-xl font-bold text-green-600">{{ $overview['muc']['status']['verified'] }}</p>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-orange-600">Pending</p>
                        <p class="text-xl font-bold text-orange-600">{{ $overview['muc']['status']['pending'] }}</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-red-600">Revision</p>
                        <p class="text-xl font-bold text-red-600">{{ $overview['muc']['status']['revision'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <section class="mt-12">
            <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Tren Pendaftar Harian</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Workshop -->
                <div class="bg-white border border-amber-500 border-l-8 rounded-xl p-6 shadow-sm">
                    <h3 class="font-jersey text-3xl text-gray-700 mb-4">
                        Workshop
                    </h3>
                    <h2 class="text-sm font-semibold text-gray-600 mb-3">Rentang 7 Hari Terakhir</h2>
                    <canvas id="chartWorkshop" height="120"></canvas>
                </div>

                <!-- WDC -->
                <div class="bg-white border border-purple-500 border-l-8 rounded-xl p-6 shadow-sm">
                    <h3 class="font-jersey text-3xl text-gray-700 mb-4">
                        WDC
                    </h3>
                    <h2 class="text-sm font-semibold text-gray-600 mb-3">Rentang 7 Hari Terakhir</h2>
                    <canvas id="chartWDC" height="120"></canvas>
                </div>

                <!-- MUC -->
                <div class="bg-white border border-blue-500 border-l-8 rounded-xl p-6 shadow-sm">
                    <h3 class="font-jersey text-3xl text-gray-700 mb-4">
                        MUC
                    </h3>
                    <h2 class="text-sm font-semibold text-gray-600 mb-3">Rentang 7 Hari Terakhir</h2>
                    <canvas id="chartMUC" height="120"></canvas>
                </div>
            </div>
        </section>

    </section>

    <script>
        function createChart(id, color, labels, data) {
            new Chart(document.getElementById(id), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendaftar',
                        data: data,
                        borderColor: color,
                        backgroundColor: color + '33',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: color,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => `${ctx.parsed.y} pendaftar`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        const labels = @json($overview['chart']['labels']);
        const workshopData = @json($overview['chart']['workshop']);
        const wdcData = @json($overview['chart']['wdc']);
        const mucData = @json($overview['chart']['muc']);

        createChart('chartWorkshop', '#f59e0b', labels, workshopData);
        createChart('chartWDC', '#8b5cf6', labels, wdcData);
        createChart('chartMUC', '#3b82f6', labels, mucData);
    </script>




@endsection

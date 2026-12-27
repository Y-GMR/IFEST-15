@extends('layouts.main')

@section('title')
    Home
@endsection

@section('content')
    {{-- TODO-JADWAL: atur placeholder di config/ifest.php. --}}
    @php
        use Carbon\Carbon;

        $events = config('events');
        $now = Carbon::now('Asia/Jakarta');

        $nearestEvent = collect($events)
            ->map(function ($event, $key) {
                return [
                    'key' => $key,
                    'name' => strtoupper($key),
                    'start' => $event['start'],
                    'end' => $event['end'],
                ];
            })
            ->filter(fn($event) => $event['end']->isFuture())
            ->sortBy('start')
            ->first();

        $eventName = $nearestEvent['name'] ?? null;
        $start = $nearestEvent['start'] ?? null;
        $end = $nearestEvent['end'] ?? null;
    @endphp


    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">

        <img src="/assets/bg/cloud.svg" class="absolute top-52 left-0 w-64 md:w-96 z-0" alt="Cloud">
        <img src="/assets/bg/cloud.svg" class="absolute top-64 right-0 w-64 md:w-96 [transform:scaleX(-1)] z-0" alt="Cloud">

        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="text-center font-jersey mt-10">
                <h1 class="text-6xl md:text-7xl lg:text-8xl text-white text-center [filter:drop-shadow(0_0_10px_#E25AB5)]">
                    <span class="block sm:inline">From Limited</span>
                    <span class="block sm:inline">to Limitless</span>
                </h1>
                <h2
                    class="text-[#E144BD] text-2xl md:text-4xl lg:text-5xl text-center [filter:drop-shadow(0_0_12px_rgba(255,255,255,0.4))]">
                    Restriction Sparks Greater Innovation
                </h2>
            </div>
            <div class="flex justify-center mt-10">
                <div class="flex flex-col items-center">
                    <img src="/assets/mario.svg" class="w-32 md:w-40" alt="Mario">
                    <a href="/register"
                        class="inline-block relative transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                        <img src="/assets/btn_daftar.svg" class="w-64 -mt-12" alt="Button">
                    </a>
                </div>
            </div>
            <p class="text-center text-white font-jersey text-lg md:text-xl leading-relaxed max-w-6xl mx-auto mt-10">
                Informatics Festival (IFEST) adalah program tahunan berskala besar yang diselenggarakan oleh
                <span class="text-[#67B8FF]">HIMAFORKA</span>
                <span class="text-[#FFB700]">UAJY</span>
                sebagai wadah pengembangan diri, kreativitas, dan inovasi di bidang teknologi informasi. IFEST hadir tidak
                hanya
                sebagai ajang kompetisi, tetapi juga sebagai ruang edukasi dan kolaborasi yang mempertemukan pelajar,
                mahasiswa,
                serta masyarakat umum dalam satu festival teknologi.
            </p>
            <img src="/assets/arrow_d.svg" class="mx-auto flex mt-16 w-20" alt="Arrow">
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full  object-cover z-0" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="text-center font-jersey">
                <h2 class="text-[#955FB8] text-2xl md:text-3xl">Jangan sampai ketinggalan!</h2>
                <h2 id="countdown-title" class="text-[#DB282F] text-4xl md:text-6xl mt-3">
                    @if (config('ifest.placeholder'))
                        Jadwal akan diumumkan
                    @elseif ($eventName)
                        Menghitung waktu...
                    @else
                        Semua event telah selesai 🎉
                    @endif
                </h2>
                <div class="flex justify-center gap-4 md:gap-8 mt-10">
                    <div class="flex flex-col items-center">
                        <div id="hours" class="text-7xl lg:text-8xl text-white font-bold tracking-wider"
                            style="text-shadow: 0 0 20px rgba(255,255,255,0.5)">{{ config('ifest.placeholder') ? 'XX' : '00' }}</div>
                        <div class="text-white text-xl md:text-2xl mt-1">JAM</div>
                    </div>

                    <div class="text-5xl md:text-7xl lg:text-8xl text-white font-bold self-start">:</div>

                    <div class="flex flex-col items-center">
                        <div id="minutes" class="text-7xl lg:text-8xl text-white font-bold tracking-wider"
                            style="text-shadow: 0 0 20px rgba(255,255,255,0.5)">{{ config('ifest.placeholder') ? 'XX' : '00' }}</div>
                        <div class="text-white text-xl md:text-2xl mt-1">MENIT</div>
                    </div>

                    <div class="text-5xl md:text-7xl lg:text-8xl text-white font-bold self-start">:</div>

                    <div class="flex flex-col items-center">
                        <div id="seconds" class="text-7xl lg:text-8xl text-white font-bold tracking-wider"
                            style="text-shadow: 0 0 20px rgba(255,255,255,0.5)">{{ config('ifest.placeholder') ? 'XX' : '00' }}</div>
                        <div class="text-white text-xl md:text-2xl mt-1">DETIK</div>
                    </div>
                </div>
            </div>
            <div class="mt-20 md:mt-28">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ code
                    <span class="text-white">TIMELINE</span>.txt
                </h1>

                <div class="my-10 lg:my-36 flex flex-col items-center gap-4 md:flex-row md:gap-10">
                    <img src="/assets/flag.svg" alt="Flag" class=" flex-shrink-0 w-16 mb-5 md:mb-0">

                    <!-- Mobile View -->
                    <div class="lg:hidden flex flex-col gap-8 w-full px-4">
                        <div class="flex flex-col items-center text-center font-jersey">
                            <div
                                class="w-8 h-8 rounded-full bg-[#EA7078] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                1</div>
                            <h2 class="text-4xl text-[#EA7078]">{{ config('ifest.placeholder') ?? config('events.ctf.start')->locale('id')->translatedFormat('d M y') }}</h2>
                            <h3 class="text-xl text-[#1EC6C4]">📌 Web IFEST #15</h3>
                            <div class="flex gap-2">
                                <img src="/assets/coin.svg" alt="" class="w-8 mb-10 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/diamond.svg" alt="">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 mb-10 lg:w-auto">
                            </div>
                            <h3 class="text-2xl text-white">Pendaftaran <br>Capture The Flag</h3>
                        </div>
                        <div class="flex flex-col items-center text-center font-jersey">
                            <div
                                class="w-8 h-8 rounded-full bg-[#E9C481] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                2</div>
                            <h2 class="text-4xl text-[#E9C481]">{{ config('ifest.placeholder') ?? config('events.wdc.start')->locale('id')->translatedFormat('d M y') }}</h2>
                            <h3 class="text-xl text-[#1EC6C4]">📌 Web IFEST #15</h3>
                            <div class="flex gap-2">
                                <img src="/assets/coin.svg" alt="" class="w-8 mb-10 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/diamond.svg" alt="">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 mb-10 lg:w-auto">
                            </div>
                            <h3 class="text-2xl text-white">Pendaftaran <br>Web Development Competition</h3>
                        </div>

                        <div class="flex flex-col items-center text-center font-jersey">
                            <div
                                class="w-8 h-8 rounded-full bg-[#CE7DD1] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                3</div>
                            <h2 class="text-4xl text-[#CE7DD1]">{{ config('ifest.placeholder') ?? config('events.sandbox.start')->locale('id')->translatedFormat('d M y') }}</h2>
                            <h3 class="text-xl text-[#1EC6C4]">📌 Web IFEST #15</h3>
                            <div class="flex gap-2">
                                <img src="/assets/coin.svg" alt="" class="w-8 mb-10 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/diamond.svg" alt="">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 mb-10 lg:w-auto">
                            </div>
                            <h3 class="text-2xl text-white">Pendaftaran <br>Sandbox</h3>
                        </div>
                    </div>

                    <!-- Desktop View -->
                    <div class="hidden lg:flex gap-3 lg:gap-5 items-center justify-center mx-auto relative">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <div class="relative flex flex-col items-center">
                            <div
                                class="absolute -top-[7.5rem] left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#EA7078] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    1</div>
                                <h2 class="text-3xl lg:text-5xl text-[#EA7078]">{{ config('ifest.placeholder') ?? config('events.ctf.start')->locale('id')->translatedFormat('d M y') }}</h2>
                                <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Web IFEST #15</h3>
                                <h3 class="text-sm lg:text-xl text-white mt-8 lg:mt-16">Pendaftaran <br> Capture The Flag</h3>
                            </div>
                            <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto">
                        </div>
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <div class="relative flex flex-col items-center">
                            <div
                                class="absolute -top-[7.5rem] left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#E9C481] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    2</div>
                                <h2 class="text-3xl lg:text-5xl text-[#E9C481]">{{ config('ifest.placeholder') ?? config('events.wdc.start')->locale('id')->translatedFormat('d M y') }}</h2>
                                <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Web IFEST #15</h3>
                                <h3 class="text-sm lg:text-xl text-white mt-8 lg:mt-16">Pendaftaran <br> Web Development
                                    Competition</h3>
                            </div>
                            <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto">
                        </div>
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <div class="relative flex flex-col items-center">
                            <div
                                class="absolute -top-[7.5rem] left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CE7DD1] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    3</div>
                                <h2 class="text-3xl lg:text-5xl text-[#CE7DD1]">{{ config('ifest.placeholder') ?? config('events.sandbox.start')->locale('id')->translatedFormat('d M y') }}</h2>
                                <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Web IFEST #15</h3>
                                <h3 class="text-sm lg:text-xl text-white mt-8 lg:mt-16">Pendaftaran <br> Sandbox</h3>
                            </div>
                            <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto">
                        </div>
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                        <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                    </div>

                    <img src="/assets/flag.svg" alt="Flag" class="flex-shrink-0 w-16 mt-5 md:mt-0">
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">

        <div class="relative max-w-7xl mx-auto px-6 z-10">
            <div class="mt-10 md:mt-16">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ vi
                    <span class="text-white">HIGHLIGHT</span>.json
                </h1>
            </div>
            <div class="mt-10 mx-6">
                <div class="flex flex-col lg:flex-row justify-between gap-3 lg:gap-10">
                    <div
                        class="flex flex-col lg:flex-row gap-4 lg:gap-6 items-center lg:items-start justify-center lg:justify-start">
                        <img src="/assets/ctf_frame.svg" alt="" class="w-full max-w-md lg:max-w-lg h-auto">
                    </div>
                    <div class="w-full lg:w-3/5 font-jersey">
                        <h1 class="text-white text-4xl md:text-5xl [filter:drop-shadow(0_0_10px_#06FCFE)]">CTF</h1>
                        <h2
                            class="text-3xl md:text-5xl text-[#06FCFE] [filter:drop-shadow(0_0_12px_rgba(255,255,255,0.4))]">
                            Capture The Flag
                        </h2>
                        <div class="flex flex-wrap lg:flex-nowrap gap-3 my-4">
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                SMA/SMK/MA/Sederajat
                            </div>
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Maks. 3 Orang
                            </div>
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Rp100.000,00
                            </div>
                        </div>
                        <p class="text-white text-lg md:text-xl text-justify">
                            @include('partials.ctf-description')
                        </p>
                        <div class="flex my-5 gap-5">
                            <a href="/ctf"
                                class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                                <img src="/assets/btn_selengkapnya.svg" class="w-44 md:w-56" alt="Button">
                            </a>
                            <a href="/register"
                                class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                                <img src="/assets/btn_daftar_detail.svg" class="w-[7.5rem] md:w-[9.5rem]" alt="Button">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">

        <div class="relative max-w-7xl mx-auto px-6 z-10">
            <div class="mt-10 mx-6">
                <div class="flex flex-col lg:flex-row justify-between gap-3 lg:gap-10">
                    <div
                        class="flex flex-col lg:flex-row gap-4 lg:gap-6 items-center lg:items-start justify-center lg:justify-start">
                        <img src="/assets/wdc_frame.svg" alt="" class="w-full max-w-md lg:max-w-lg h-auto">
                    </div>
                    <div class="w-full lg:w-3/5 font-jersey">
                        <h1 class="text-white text-4xl md:text-5xl [filter:drop-shadow(0_0_10px_#E25AB5)]">WDC</h1>
                        <h2
                            class="text-3xl md:text-5xl text-[#E144BD] [filter:drop-shadow(0_0_12px_rgba(255,255,255,0.4))]">
                            Web Development Competition</h2>
                        <div class="flex flex-wrap lg:flex-nowrap gap-3 my-4">
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Mahasiswa/i S1/D4/D3
                            </div>
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Maks. 3 Orang
                            </div>
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Rp50.000,00
                            </div>
                        </div>
                        <p class="text-white text-lg md:text-xl text-justify">
                            <span class="text-[#E144BD]">Web Development Competition</span> adalah kompetisi yang berfokus
                            pada perancangan sistem dan desain informasi digital
                            berbasis website. WDC IFEST #15 mengangkat tema <span class="text-[#E144BD]">“Empowering
                                Students Through
                                Innovative Productivity Tools”</span>,
                            kompetisi ini mengajak mahasiswa untuk menciptakan solusi web yang inovatif, sederhana, dan
                            fungsional guna membantu meningkatkan produktivitas belajar.
                        </p>
                        <div class="flex my-5 gap-5">
                            <a href="/wdc"
                                class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                                <img src="/assets/btn_selengkapnya.svg" class="w-44 md:w-56" alt="Button">
                            </a>
                            <a href="/register"
                                class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                                <img src="/assets/btn_daftar_detail.svg" class="w-[7.5rem] md:w-[9.5rem]" alt="Button">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">

        <div class="relative max-w-7xl mx-auto px-6 z-10">
            <div class="mt-10 mx-6">
                <div class="flex flex-col lg:flex-row justify-between gap-3 lg:gap-10">
                    <div
                        class="flex flex-col lg:flex-row gap-4 lg:gap-6 items-center lg:items-start justify-center lg:justify-start">
                        <img src="/assets/sandbox_frame.svg" alt="" class="w-full max-w-md lg:max-w-lg h-auto">
                    </div>
                    <div class="w-full lg:w-3/5 font-jersey">
                        <h1 class="text-white text-4xl md:text-5xl [filter:drop-shadow(0_0_10px_#FF8800)]">Sandbox</h1>
                        <h2
                            class="text-3xl md:text-5xl text-[#FF8800] [filter:drop-shadow(0_0_12px_rgba(255,255,255,0.4))]">
                            Lokal 2026
                        </h2>
                        <div class="flex flex-wrap lg:flex-nowrap gap-3 my-4">
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                SMA Kelas 10–12
                            </div>
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Se-Yogyakarta
                            </div>
                            <div
                                class="bg-[#FFB700] rounded-full px-3 md:px-5 py-1 md:py-2 text-lg md:text-xl w-fit whitespace-nowrap">
                                Rp40.000,00
                            </div>
                        </div>
                        <p class="text-white text-lg md:text-xl text-justify">
                            <span class="text-[#FF8800]">Sandbox Lokal 2026 </span> adalah kegiatan yang berfokus pada
                            pengembangan perangkat lunak dengan
                            bantuan Artificial Intelligence. Sandbox ini berkolaborasi dengan Devcode yang mengangkat
                            tema
                            <span class="text-[#FF8800]">“Vibe Coding: Unleashing Creativity Beyond Syntax”</span>,
                            sandbox ini mengajak peserta sebagai programmer yang mampu fokus kepada ide kreatif mereka
                            dibandingkan fokus memikirkan coding.
                        </p>
                        <div class="flex my-5 gap-5">
                            <a href="/sandbox"
                                class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                                <img src="/assets/btn_selengkapnya.svg" class="w-44 md:w-56" alt="Button">
                            </a>
                            <a href="/register"
                                class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                                <img src="/assets/btn_daftar_detail.svg" class="w-[7.5rem] md:w-[9.5rem]" alt="Button">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full  bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover [transform:scaleX(-1)]  z-0"
            alt="Star">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10 md:mt-16">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ tar
                    <span class="text-white">-xyz</span>
                </h1>

                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        SPONSORS
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2 whitespace-nowrap">
                        Terima kasih kepada para sponsor yang telah
                        <br class="block md:hidden"> mendukung
                        <br class="hidden md:block">
                        terselenggaranya acara ini.
                    </p>
                    <div class="my-5 flex justify-center">
                        <a href="/sponsorship" id="btnShine"
                            class="btn-shine relative inline-flex items-center gap-2 bg-gradient-to-r from-[#FFB700] to-[#FFD966] text-slate-800 text-xl
          px-5 py-2 rounded-full shadow-lg shadow-yellow-500/30 transform transition-all duration-300 hover:scale-105 hover:shadow-yellow-500/50 active:scale-95">
                            Ajukan Kerja Sama
                        </a>
                    </div>
                </div>
                <div class="overflow-hidden mt-10">
                    <div class="flex gap-5 animate-marquee">
                        <!-- Set 1 -->
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/8njcgKXf/Logo-Raya-Color.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/K1Gw95p/bisa-pilih-salah-1-Logo-Blue-Yellow.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/9mLp418C/creative-digital-printing.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/jvfKhNDR/Logo-Nakia-Komputer-Sponsor.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/rGG5pKW1/Logo-bro-n-brew.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/HD3YwCx5/Logo-taksu-Teknologi.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <a href="https://lnk.bio/topcomputerjogja" target="_blank">
                            <div
                                class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                                <img src="https://i.ibb.co.com/k61BrhBF/Tunggal-TOPG-1-BG-cerah-3x.png" alt=""
                                    class="w-full h-full object-contain drop-shadow-xl">
                            </div>
                        </a>

                        <!-- Set 2 -->
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/8njcgKXf/Logo-Raya-Color.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/K1Gw95p/bisa-pilih-salah-1-Logo-Blue-Yellow.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/9mLp418C/creative-digital-printing.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/jvfKhNDR/Logo-Nakia-Komputer-Sponsor.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/rGG5pKW1/Logo-bro-n-brew.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/HD3YwCx5/Logo-taksu-Teknologi.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <a href="https://lnk.bio/topcomputerjogja" target="_blank">
                            <div
                                class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                                <img src="https://i.ibb.co.com/k61BrhBF/Tunggal-TOPG-1-BG-cerah-3x.png" alt=""
                                    class="w-full h-full object-contain drop-shadow-xl">
                            </div>
                        </a>
                    </div>
                </div>

                <div class="mt-14 text-center font-jersey">
                    <h1 class="text-4xl md:text-5xl text-[#9195A4]">
                        MEDIA PARTNER
                    </h1>
                </div>

                <div class="overflow-hidden mt-8">
                    <div class="flex gap-5 animate-marquee-media">
                        <!-- Set 1 -->
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/W4k46NH2/Logo-Kabar-Lomba.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/kVfckmLQ/Tekno-Even.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/XkYGLYf1/gudanglombaid.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/sdzyqtmf/infolombasch.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/yFvHzLhr/infolombaest.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/60MY1qFx/hmif-uisi-logo-11zon.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/Ndfq0QZg/Logo-Himatika-ubr-11zon.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/KcTNcxFz/hmjbi-poliwangi-11zon.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/3Y76B1Kq/Logo-HMIF-UNJAYA.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/RkJVrq2H/Default-Colored-Logo-HMIF-UMN.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/LXGHFPJr/hmti-unud.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/h1xSWdTF/himafortic-unugha.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/ZRGz5LQ1/Logo-csrelatedcompetitions.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>

                        <!-- Set 2 -->
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/W4k46NH2/Logo-Kabar-Lomba.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/kVfckmLQ/Tekno-Even.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/XkYGLYf1/gudanglombaid.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/sdzyqtmf/infolombasch.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/yFvHzLhr/infolombaest.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/60MY1qFx/hmif-uisi-logo-11zon.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/Ndfq0QZg/Logo-Himatika-ubr-11zon.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/KcTNcxFz/hmjbi-poliwangi-11zon.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/3Y76B1Kq/Logo-HMIF-UNJAYA.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/RkJVrq2H/Default-Colored-Logo-HMIF-UMN.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/LXGHFPJr/hmti-unud.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/h1xSWdTF/himafortic-unugha.jpg" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-md p-3 md:p-5 flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/ZRGz5LQ1/Logo-csrelatedcompetitions.png" alt=""
                                class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $faqs = [
            [
                'q' => 'Apa itu IFEST?',
                'a' =>
                    'Informatics Fesival (iFest) adalah acara tahunan yang diselenggarakan oleh HIMAFORKA Universitas Atma Jaya Yogyakarta sebagai wadah pengembangan minat dan kreativitas di bidang teknologi dan informatika. ',
            ],
            [
                'q' => 'IFEST ada acara apa saja? ',
                'a' =>
                    'IFEST memiliki rangkaian acara yang seru tentunya, yaitu Capture The Flag (CTF), Web Development Competition (WDC), dan Sandbox.',
            ],
            [
                'q' => 'Siapa saja yang boleh ikut IFEST?',
                'a' =>
                    'Pelajar dan mahasiswa dapat mengikuti lomba sesuai syarat masing-masing. Sandbox khusus untuk siswa SMA kelas 10, 11, dan 12.',
            ],
            [
                'q' => 'IFEST diadakan setiap tahun atau hanya tahun ini saja?',
                'a' => 'IFEST dilaksanakan setiap tahunnya.',
            ],
            [
                'q' => 'Apakah IFEST dilaksanakan secara offline?',
                'a' =>
                    'Lomba dalam IFEST dilaksanakan secara hybrid, dimana babak final dilaksanakan secara offline. Sedangkan acara sandbox diadakan secara offline.',
            ],
            [
                'q' => 'Dimana saya bisa mendapatkan informasi terbaru terkait IFEST?',
                'a' => 'Informasi terbaru terkait iFest dapat dilihat melalui website IFEST dan Instagram IFEST.',
            ],
            [
                'q' => 'Jika ada pertanyaan lain, harus ke mana?',
                'a' =>
                    'Tenang saja, pertanyaan lain terkait IFEST dapat menghubungi panitia melalui kontak yang tersedia di website atau melalui akun Instagram resmi IFEST.',
            ],
            [
                'q' => 'Apakah seluruh anggota harus membuat akun?',
                'a' => 'Tidak perlu, yang membuat akun hanyalah ketua tim.',
            ],
        ];
    @endphp

    <section class="w-full min-h-screen bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover [transform:scaleX(-1)]  z-0"
            alt="Star">
        <img src="/assets/cloud.svg" class="absolute w-full h-auto object-cover bottom-0" alt="">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10 md:mt-16">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ ./<span class="text-white">FAQ</span>
                </h1>
            </div>

            <div class="my-10 mx-5 gap-8 flex flex-col">
                @foreach ($faqs as $index => $faq)
                    <div class="border-b border-white/20 pb-3">
                        <button onclick="toggleFAQ({{ $index }})"
                            class="w-full flex justify-between items-center text-white font-jersey text-xl md:text-2xl focus:outline-none text-start group">

                            <span class="flex-1 mr-3">
                                <span class="text-[#FFB700]">[?]</span>
                                <span
                                    class="hover:underline underline-offset-4 decoration-2 transition-all duration-300">{{ $faq['q'] }}</span>
                            </span>

                            <span id="icon-{{ $index }}"
                                class="text-[#FFB700] font-jersey text-3xl md:text-4xl flex-shrink-0 transition-transform duration-300">
                                {{ $index === 0 ? '-' : '+' }}
                            </span>
                        </button>

                        <div id="answer-{{ $index }}"
                            class="{{ $index === 0 ? '' : 'hidden' }} mt-3 font-jersey text-white/80 text-xl md:text-2xl transition-all duration-300 ease-in-out">
                            <span class="text-[#FFB700]">[>]</span> {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        function toggleFAQ(id) {
            const answer = document.getElementById(`answer-${id}`);
            const icon = document.getElementById(`icon-${id}`);

            answer.classList.toggle("hidden");

            if (answer.classList.contains("hidden")) {
                icon.textContent = "+";
                icon.classList.remove("rotate-180");
            } else {
                icon.textContent = "−";
                icon.classList.add("rotate-180");
            }
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                } else {
                    entry.target.classList.remove('visible');
                }
            });
        });

        const btnShine = document.getElementById('btnShine');
        if (btnShine) observer.observe(btnShine);

        @unless (config('ifest.placeholder'))
        const eventName = @json($eventName);
        const startTime = @json($start?->toIso8601String());
        const endTime = @json($end?->toIso8601String());

        const titleEl = document.getElementById('countdown-title');
        const hoursEl = document.getElementById('hours');
        const minutesEl = document.getElementById('minutes');
        const secondsEl = document.getElementById('seconds');

        if (!eventName) {
            titleEl.innerText = "Semua acara telah selesai 🎉";
            titleEl.classList.remove("text-[#DB282F]");
            titleEl.classList.add("text-green-500");
        } else {
            const start = new Date(startTime).getTime();
            const end = new Date(endTime).getTime();

            function updateCountdown() {
                const now = new Date().getTime();

                let target, titleText;

                if (now < start) {
                    target = start;
                    titleText = `Pendaftaran ${eventName} Segera Dibuka`;
                    titleEl.classList.remove("text-[#DB282F]");
                    titleEl.classList.add("text-green-500");
                } else if (now >= start && now <= end) {
                    target = end;
                    titleText = `Batas Pendaftaran ${eventName}`;
                    titleEl.classList.remove("text-green-500");
                    titleEl.classList.add("text-[#DB282F]");
                } else {
                    target = null;
                    titleText = `Pendaftaran telah ditutup 🎉`;
                    titleEl.classList.remove("text-[#DB282F]");
                    titleEl.classList.add("text-green-500");
                }

                if (!target) {
                    hoursEl.innerText = "00";
                    minutesEl.innerText = "00";
                    secondsEl.innerText = "00";
                    titleEl.innerText = titleText;
                    return;
                }

                const diff = target - now;
                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                hoursEl.innerText = String(hours).padStart(2, '0');
                minutesEl.innerText = String(minutes).padStart(2, '0');
                secondsEl.innerText = String(seconds).padStart(2, '0');
                titleEl.innerText = titleText;
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        }
        @endunless
    </script>

    <style>
        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 20s linear infinite;
        }

        .animate-marquee:hover {
            animation-play-state: paused;
        }

        @keyframes marquee-right {
            0% {
                transform: translateX(-50%);
            }

            100% {
                transform: translateX(0);
            }
        }

        .animate-marquee-media {
            display: flex;
            width: max-content;
            animation: marquee-right 20s linear infinite;
        }

        .animate-marquee-media:hover {
            animation-play-state: paused;
        }

        .btn-shine::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 9999px;
            padding: 2px;
            background: conic-gradient(from var(--angle),
                    transparent 0deg,
                    transparent 60deg,
                    rgba(255, 255, 255, 0.4) 80deg,
                    rgba(255, 255, 255, 0.9) 90deg,
                    rgba(255, 255, 255, 0.4) 100deg,
                    transparent 120deg,
                    transparent 360deg);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            animation: rotate-border 2s steps(60) infinite;
            animation-play-state: paused;
        }

        .btn-shine.visible::before {
            animation-play-state: running;
        }

        @property --angle {
            syntax: '<angle>';
            initial-value: 0deg;
            inherits: false;
        }

        @keyframes rotate-border {
            0% {
                --angle: 0deg;
            }

            100% {
                --angle: 360deg;
            }
        }
    </style>
@endsection

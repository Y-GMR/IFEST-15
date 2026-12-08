@extends('layouts.main')

@section('title')
    About Us
@endsection

@section('content')
    @php
        $path = public_path('assets/data/team.json');
        $teamData = json_decode(file_get_contents($path), true);

        function getBidangMembers($teamData, $namaBidang)
        {
            foreach ($teamData as $bidang) {
                if ($bidang['bidang'] === $namaBidang) {
                    $hasil = [];

                    if ($namaBidang === 'Pengurus Harian') {
                        $hasil[] = [
                            'nama' => $bidang['koordinator']['nama'],
                            'img' => $bidang['koordinator']['img'] ?? '',
                            'posisi' => 'Ketua',
                        ];

                        if (isset($bidang['anggota'][0])) {
                            $hasil[] = [
                                'nama' => $bidang['anggota'][0]['nama'],
                                'img' => $bidang['anggota'][0]['img'] ?? '',
                                'posisi' => 'Sekretaris',
                            ];
                        }

                        if (isset($bidang['anggota'][1])) {
                            $hasil[] = [
                                'nama' => $bidang['anggota'][1]['nama'],
                                'img' => $bidang['anggota'][1]['img'] ?? '',
                                'posisi' => 'Bendahara',
                            ];
                        }

                        return $hasil;
                    }

                    $hasil[] = [
                        'nama' => $bidang['koordinator']['nama'],
                        'img' => $bidang['koordinator']['img'] ?? '',
                        'posisi' => 'Koordinator',
                    ];

                    foreach ($bidang['anggota'] as $anggota) {
                        $hasil[] = [
                            'nama' => $anggota['nama'],
                            'img' => $anggota['img'] ?? '',
                            'posisi' => 'Anggota',
                        ];
                    }

                    return $hasil;
                }
            }

            return [];
        }

        $pengurusHarian = getBidangMembers($teamData, 'Pengurus Harian');
        $acara = getBidangMembers($teamData, 'Acara');
        $muldok = getBidangMembers($teamData, 'Multimedia dan Dokumentasi');
        $sekret = getBidangMembers($teamData, 'Sekretariat');
        $pa = getBidangMembers($teamData, 'Public Affairs');
        $wd = getBidangMembers($teamData, 'Web Development');
        $usda = getBidangMembers($teamData, 'Usaha Dana');
        $perkap = getBidangMembers($teamData, 'Perlengkapan');

        $allPeople = array_merge($pengurusHarian, $acara, $muldok, $sekret, $pa, $wd, $usda, $perkap);

        shuffle($allPeople);
        $randomPeople = array_slice($allPeople, 0, 5);
    @endphp


    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/bg/cloud.svg" class="absolute top-52 left-0 w-64 md:w-96 z-0" alt="Cloud">
        <img src="/assets/bg/cloud.svg" class="absolute top-64 right-0 w-64 md:w-96 [transform:scaleX(-1)] z-0" alt="Cloud">

        <img src="/assets/bg/cloud.svg" class="absolute bottom-96 md:bottom-0 left-0 w-64 md:w-96 z-0" alt="Cloud">
        <img src="/assets/bg/cloud.svg"
            class="absolute bottom-40 md:bottom-16 right-0 w-64 md:w-96 [transform:scaleX(-1)] z-0" alt="Cloud">
        <img src="/assets/hill_2.svg" class="absolute w-full h-full object-cover z-0" alt="Hill">

        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10 text-center font-jersey">
                <h1 class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                    TENTANG KAMI
                </h1>
                <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                    Di IFEST #14, tim kami berdedikasi untuk menjadikan setiap rangkaian acara lebih terstruktur,
                    <br class="hidden md:block">
                    interaktif, dan bermakna bagi peserta, sponsor, dan seluruh pihak yang terlibat.
                </p>
            </div>

            <div class="mt-[32rem] md:mt-[30rem] lg:mt-[33rem] relative">
                <div class="absolute bottom-0 left-0 right-0 h-[400px] md:h-[500px] pointer-events-none">
                    <div
                        class="absolute bottom-[220px] left-[5%] md:bottom-8 lg:bottom-10
                    w-28 md:w-44 lg:w-52 transform -rotate-12">
                        <div class="animate-float-slow pointer-events-auto">
                            @php $p = $randomPeople[0] ?? null; @endphp
                            @if ($p)
                                <div
                                    class="bg-white rounded-xl md:rounded-2xl shadow-2xl overflow-hidden border-4 md:border-8 border-white hover:scale-110 hover:duration-300 transition-transform cursor-pointer">
                                    <div class="aspect-[3/4] bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                    <div class="px-2 py-1 md:px-4 md:py-3">
                                        <h3 class="font-bold text-gray-900 text-[10px] md:text-base leading-tight">
                                            {{ $p['nama'] }}
                                        </h3>
                                        <p class="text-[8px] md:text-sm text-gray-600">
                                            {{ $p['posisi'] }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div
                        class="absolute bottom-[240px] left-[35%] md:bottom-16 md:left-[19%] lg:bottom-20 lg:left-[21%]
                    w-32 md:w-48 lg:w-56 transform -rotate-3">
                        <div class="animate-float pointer-events-auto" style="animation-delay:.5s">
                            @php $p = $randomPeople[1] ?? null; @endphp
                            @if ($p)
                                <div
                                    class="bg-white rounded-xl md:rounded-2xl shadow-2xl overflow-hidden border-4 md:border-8 border-white hover:scale-110 hover:duration-300 transition-transform cursor-pointer">
                                    <div class="aspect-[3/4] bg-gradient-to-br from-green-100 to-green-200">
                                        <div class="w-full h-full flex items-center justify-center text-green-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                    <div class="px-2 py-1 md:px-4 md:py-3">
                                        <h3 class="font-bold text-gray-900 text-[10px] md:text-base leading-tight">
                                            {{ $p['nama'] }}
                                        </h3>
                                        <p class="text-[8px] md:text-sm text-gray-600">
                                            {{ $p['posisi'] }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div
                        class="absolute bottom-[220px] right-[5%] md:bottom-12 md:left-[49%] md:-translate-x-1/2
                    w-28 md:w-52 lg:w-60 transform rotate-6">
                        <div class="animate-float-fast pointer-events-auto" style="animation-delay:1s">
                            @php $p = $randomPeople[2] ?? null; @endphp
                            @if ($p)
                                <div
                                    class="bg-white rounded-xl md:rounded-2xl shadow-2xl overflow-hidden border-4 md:border-8 border-white hover:scale-110 hover:duration-300 transition-transform cursor-pointer">
                                    <div class="aspect-[3/4] bg-gradient-to-br from-cyan-100 to-cyan-200">
                                        <div class="w-full h-full flex items-center justify-center text-cyan-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                    <div class="px-2 py-1 md:px-4 md:py-3">
                                        <h3 class="font-bold text-gray-900 text-[10px] md:text-base leading-tight">
                                            {{ $p['nama'] }}
                                        </h3>
                                        <p class="text-[8px] md:text-sm text-gray-600">
                                            {{ $p['posisi'] }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div
                        class="absolute bottom-[40px] left-[18%] md:bottom-16 md:left-auto md:right-[18%] lg:bottom-20 lg:right-[22%]
                    w-28 md:w-48 lg:w-56 transform -rotate-6 md:rotate-8">
                        <div class="animate-float pointer-events-auto" style="animation-delay:1.5s">
                            @php $p = $randomPeople[3] ?? null; @endphp
                            @if ($p)
                                <div
                                    class="bg-white rounded-xl md:rounded-2xl shadow-2xl overflow-hidden border-4 md:border-8 border-white hover:scale-110 hover:duration-300 transition-transform cursor-pointer">
                                    <div class="aspect-[3/4] bg-gradient-to-br from-teal-100 to-teal-200">
                                        <div class="w-full h-full flex items-center justify-center text-teal-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                    <div class="px-2 py-1 md:px-4 md:py-3">
                                        <h3 class="font-bold text-gray-900 text-[10px] md:text-base leading-tight">
                                            {{ $p['nama'] }}
                                        </h3>
                                        <p class="text-[8px] md:text-sm text-gray-600">
                                            {{ $p['posisi'] }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div
                        class="absolute bottom-[40px] right-[18%] md:bottom-8 md:right-8 lg:bottom-10 lg:right-12
                    w-28 md:w-44 lg:w-52 transform rotate-12">
                        <div class="animate-float-slow pointer-events-auto" style="animation-delay:2s">
                            @php $p = $randomPeople[4] ?? null; @endphp
                            @if ($p)
                                <div
                                    class="bg-white rounded-xl md:rounded-2xl shadow-2xl overflow-hidden border-4 md:border-8 border-white hover:scale-110 hover:duration-300 transition-transform cursor-pointer">
                                    <div class="aspect-[3/4] bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                    <div class="px-2 py-1 md:px-4 md:py-3">

                                        <h3 class="font-bold text-gray-900 text-[10px] md:text-base leading-tight">
                                            {{ $p['nama'] }}
                                        </h3>
                                        <p class="text-[8px] md:text-sm text-gray-600">
                                            {{ $p['posisi'] }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-center font-jersey ">
                <a href="#see-all" id="btnShine"
                    class="btn-shine relative inline-flex items-center gap-2 bg-gradient-to-r from-[#FFB700] to-[#FFD966] text-slate-800 text-xl
      px-5 py-2 rounded-full shadow-lg shadow-yellow-500/30 transform transition-all duration-300 hover:scale-105 hover:shadow-yellow-500/50 active:scale-95">
                    Lihat Semua
                </a>
            </div>

            <div class="mt-16">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ nano
                    <span class="text-white">FACTS.txt</span>
                </h1>
                <h2 class="mt-10 font-jersey text-white text-2xl md:text-4xl lg:text-5xl text-justify">Kami adalah sebuah
                    tim
                    yang
                    terdiri dari berbagai
                    divisi,
                    dengan semangat
                    yang
                    sama untuk mengembangkan pionir melalui kompetisi dan workshop teknologi untuk berinovasi dan
                    bersinergi.
                </h2>
                <h3 class="mt-5 text-md md:text-xl text-white italic">
                    - Oleh tim dengan passion dalam bidang Informatika
                </h3>
                <div class="flex flex-col md:flex-row justify-center items-center md:gap-10 lg:gap-12 mt-16 font-jersey">
                    <div class="flex flex-col items-center group">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur-xl opacity-40 group-hover:opacity-60 transition-opacity duration-300">
                            </div>

                            <div
                                class="relative bg-white/10 backdrop-blur-md rounded-2xl px-8 py-6 md:px-10 md:py-7 border border-white/20 shadow-2xl transform group-hover:scale-105 transition-all duration-300">
                                <div id="hours"
                                    class="text-6xl md:text-7xl lg:text-8xl font-bold bg-gradient-to-br from-white via-purple-100 to-pink-200 bg-clip-text text-transparent tracking-wider">
                                    60
                                </div>
                            </div>
                        </div>
                        <div class="text-white/90 text-xl md:text-xl lg:text-2xl mt-3 font-semibold tracking-wide">ANGGOTA
                        </div>
                    </div>
                    <div class="text-7xl md:text-6xl lg:text-7xl text-white/30 font-thin rotate-90 md:rotate-0">|</div>
                    <div class="flex flex-col items-center group">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl blur-xl opacity-40 group-hover:opacity-60 transition-opacity duration-300">
                            </div>

                            <div
                                class="relative bg-white/10 backdrop-blur-md rounded-2xl px-8 py-6 md:px-10 md:py-7 border border-white/20 shadow-2xl transform group-hover:scale-105 transition-all duration-300">
                                <div id="minutes"
                                    class="text-6xl md:text-7xl lg:text-8xl font-bold bg-gradient-to-br from-white via-blue-100 to-cyan-200 bg-clip-text text-transparent tracking-wider">
                                    3
                                </div>
                            </div>
                        </div>
                        <div class="text-white/90 text-xl md:text-xl lg:text-2xl mt-3 font-semibold tracking-wide">ACARA
                        </div>
                    </div>
                    <div class="text-7xl md:text-6xl lg:text-7xl text-white/30 font-thin rotate-90 md:rotate-0">|</div>
                    <div class="flex flex-col items-center group">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl blur-xl opacity-40 group-hover:opacity-60 transition-opacity duration-300">
                            </div>

                            <div
                                class="relative bg-white/10 backdrop-blur-md rounded-2xl px-8 py-6 md:px-10 md:py-7 border border-white/20 shadow-2xl transform group-hover:scale-105 transition-all duration-300">
                                <div id="seconds"
                                    class="text-6xl md:text-7xl lg:text-8xl font-bold bg-gradient-to-br from-white via-green-100 to-emerald-200 bg-clip-text text-transparent tracking-wider">
                                    1
                                </div>
                            </div>
                        </div>
                        <div class="text-white/90 text-xl md:text-xl lg:text-2xl mt-3 font-semibold tracking-wide">TUJUAN
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/hum_cat.png" class="absolute w-full h-full object-cover z-0" alt="Human Cat">

        <div class="relative max-w-7xl mx-auto px-6 z-10">
            <div class="mt-10 md:mt-16">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ cat
                    <span class="text-white">VISION_MISSION</span>.json
                </h1>
            </div>
            <div
                class="flex flex-col lg:flex-row justify-center items-stretch gap-20 lg:gap-8 mt-20 mb-10 max-w-7xl mx-auto">

                <div class="relative group flex w-full lg:w-1/2 justify-center">
                    <div class="absolute -top-14 left-1/2 -translate-x-1/2 z-30">
                        <img src="/assets/about_vision.svg" alt="Visi Icon"
                            class="w-28 drop-shadow-2xl
                    transition-transform duration-300 ease-out
                    group-hover:scale-105 group-hover:-translate-y-1">
                    </div>

                    <div
                        class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-3xl
                        w-full border-2 border-yellow-400 shadow-xl p-6
                        hover:shadow-2xl lg:hover:scale-105 transition-all duration-300
                        relative overflow-hidden flex flex-col">

                        <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-amber-200 rounded-full opacity-15"></div>

                        <div class="font-jersey relative z-10 mt-10">
                            <div class="text-center mb-4">
                                <h1 class="text-3xl md:text-4xl text-amber-900 font-bold">VISI</h1>
                                <div
                                    class="w-20 h-1 bg-gradient-to-r from-yellow-500 to-amber-500 mx-auto rounded-full mt-2">
                                </div>
                            </div>
                        </div>

                        <div class="flex-grow relative z-10 flex items-center">
                            <p class="text-lg md:text-xl text-gray-700 leading-relaxed text-center font-jersey">
                                Menjadi wadah pengembangan diri yang inklusif dan progresif untuk mendorong generasi muda
                                berinovasi tanpa batas, mengubah keterbatasan menjadi peluang, serta melahirkan talenta
                                informatika yang kreatif, adaptif, dan berdaya saing.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="relative group flex w-full lg:w-1/2 justify-center">
                    <div class="absolute -top-14 left-1/2 -translate-x-1/2 z-30">
                        <img src="/assets/about_mission.svg" alt="Misi Icon"
                            class="w-28 drop-shadow-2xl
                    transition-transform duration-300 ease-out
                    group-hover:scale-105 group-hover:-translate-y-1">
                    </div>

                    <div
                        class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-3xl
                        w-full border-2 border-blue-400 shadow-xl p-6
                        hover:shadow-2xl lg:hover:scale-105 transition-all duration-300
                        relative overflow-hidden flex flex-col">

                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-cyan-200 rounded-full opacity-10"></div>

                        <div class="font-jersey relative z-10 mt-10">
                            <div class="text-center mb-4">
                                <h1 class="text-3xl md:text-4xl text-blue-900 font-bold">MISI</h1>
                                <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-cyan-600 mx-auto rounded-full mt-2">
                                </div>
                            </div>
                        </div>

                        <div class="flex-grow relative z-10 font-jersey">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-lg text-gray-700 leading-tight">
                                        Memberikan kesempatan bagi pelajar dan mahasiswa di Indonesia untuk memperluas
                                        wawasan tentang tren dan peluang di bidang informatika.
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-lg text-gray-700 leading-tight">
                                        Mengasah kemampuan pemecahan masalah melalui pendekatan analitis dan penerapan
                                        teknologi.
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-lg text-gray-700 leading-tight">
                                        Mewadahi pengembangan ide, karya, dan solusi inovatif dengan menjadikan keterbatasan
                                        sebagai pemicu kreativitas.
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-lg text-gray-700 leading-tight">
                                        Membangun lingkungan kolaboratif untuk bertukar gagasan, memperluas relasi, dan
                                        berkolaborasi dalam inovasi teknologi.
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            <div class="flex justify-center mt-20 mb-10 max-w-7xl mx-auto">
                <div class="relative group flex w-full lg:w-1/2 justify-center">
                    <div class="absolute -top-14 left-1/2 -translate-x-1/2 z-30">
                        <img src="/assets/about_core.svg" alt="Nilai Dasar Icon"
                            class="w-28 drop-shadow-2xl
                    transition-transform duration-300 ease-out
                    group-hover:scale-105 group-hover:-translate-y-1">
                    </div>

                    <div
                        class="bg-gradient-to-br from-slate-50 to-gray-50 rounded-3xl
                        w-full border-2 border-slate-400 shadow-xl p-6
                        hover:shadow-2xl lg:hover:scale-105 transition-all duration-300
                        relative overflow-hidden flex flex-col">

                        <div class="absolute top-0 right-0 w-32 h-32 bg-slate-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-gray-300 rounded-full opacity-15"></div>

                        <div class="font-jersey relative z-10 mt-10">
                            <div class="text-center mb-4">
                                <h1 class="text-3xl md:text-4xl text-slate-800 font-bold">NILAI DASAR</h1>
                                <div
                                    class="w-24 h-1 bg-gradient-to-r from-slate-600 to-gray-800 mx-auto rounded-full mt-2">
                                </div>
                            </div>
                        </div>

                        <div class="flex-grow relative z-10 font-jersey">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="text-lg text-slate-800 font-semibold leading-tight">Inklusif: </span>
                                        <span class="text-lg text-gray-700 leading-tight">Memberikan kesempatan yang setara
                                            bagi semua peserta dan panitia dengan menghargai keberagaman kemampuan serta
                                            latar belakang.</span>
                                    </div>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="text-lg text-slate-800 font-semibold leading-tight">Integritas:
                                        </span>
                                        <span class="text-lg text-gray-700 leading-tight">Menjunjung kejujuran dan tanggung
                                            jawab melalui aturan yang adil, transparan, dan pelaksanaan tugas yang
                                            disiplin.</span>
                                    </div>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="text-lg text-slate-800 font-semibold leading-tight">Humanis:
                                        </span>
                                        <span class="text-lg text-gray-700 leading-tight">Mengutamakan kenyamanan,
                                            aksesibilitas, serta komunikasi yang saling menghargai antara peserta dan
                                            panitia.</span>
                                    </div>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <span class="text-lg text-slate-800 font-semibold leading-tight">Unggul:
                                        </span>
                                        <span class="text-lg text-gray-700 leading-tight">Mendorong inovasi, kualitas karya
                                            terbaik, dan pengelolaan kegiatan yang terstruktur serta terus
                                            berkembang.</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden scroll-mt-8" id="see-all">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10 md:mt-16">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ groups
                    <span class="text-white">ifest14</span>
                </h1>
            </div>
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        PENGURUS HARIAN
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Tim inti yang bertanggung jawab atas perencanaan dan pelaksanaan IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($pengurusHarian as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0 [transform:scaleX(-1)]"
            alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        ACARA
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Penyelenggara yang mengoordinasikan dan menjalankan acara IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($acara as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        MULTIMEDIA & DOKUMENTASI
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Mengelola konten visual dan dokumentasi acara IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($muldok as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0 [transform:scaleX(-1)]"
            alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        SEKRETARIAT
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Mengelola administrasi serta koordinasi internal acara IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($sekret as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0 " alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        PUBLIC AFFAIRS
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Menjalin komunikasi, relasi, dan citra publik IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($pa as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0 [transform:scaleX(-1)]"
            alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        WEB DEVELOPMENT
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Mengembangkan dan mengelola website resmi IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($wd as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        USAHA DANA
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Mengelola penggalangan dana dan sumber pendanaan IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($usda as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0 [transform:scaleX(-1)]"
            alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 z-10 min-h-screen">
            <div class="mt-10">
                <div class="mt-10 text-center font-jersey">
                    <h1
                        class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                        PERLENGKAPAN
                    </h1>
                    <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                        Menyiapkan, mengelola, dan memastikan seluruh kebutuhan perlengkapan IFEST #14.
                    </p>
                </div>
                <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-6xl mx-auto pb-20 px-4">
                    @foreach ($perkap as $person)
                        <div class="pointer-events-auto">
                            <div class="pointer-events-auto h-full">
                                <div
                                    class="bg-white rounded-lg md:rounded-xl lg:rounded-2xl shadow-xl md:shadow-2xl overflow-hidden border-2 md:border-4 lg:border-8 border-white hover:scale-105 md:hover:scale-110 duration-300 transition-transform cursor-pointer flex flex-col h-full">

                                    <div class="aspect-[3/4] overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                                        <div class="w-full h-full flex items-center justify-center text-blue-600">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($person['nama']) }}&size=1&font-size=0.2"
                                                class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div class="px-2 py-2 md:px-3 md:py-2 lg:px-4 lg:py-3 flex flex-col flex-grow">
                                        <h3
                                            class="font-bold text-gray-900 text-xs md:text-sm lg:text-base leading-snug break-words mb-2">
                                            <?= htmlspecialchars($person['nama']) ?>
                                        </h3>

                                        <div class="mt-auto">
                                            <p class="text-[10px] md:text-xs lg:text-sm text-gray-600">
                                                <?= $person['posisi'] ?>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <script>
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
    </script>

    <style>
        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-14px);
            }

            100% {
                transform: translateY(0);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-float-slow {
            animation: float 8s ease-in-out infinite;
        }

        .animate-float-fast {
            animation: float 4.5s ease-in-out infinite;
        }

        .animate-float:hover,
        .animate-float-slow:hover,
        .animate-float-fast:hover {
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

        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

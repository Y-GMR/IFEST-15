@extends('layouts.main')

@section('title')
    Sponsorship
@endsection

@section('content')
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/bg/cloud.svg" class="absolute top-16 left-0 w-40 md:w-96 z-0" alt="Cloud">
        <img src="/assets/bg/cloud.svg" class="absolute top-28 right-0 w-40 md:w-96 [transform:scaleX(-1)] z-0" alt="Cloud">
        <img src="/assets/hill_2.svg" class="absolute w-full h-full object-cover z-0"" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10 text-center font-jersey">
                <h1 class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                    SPONSORSHIP
                </h1>
                <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                    Jadilah sponsor dan wujudkan kolaborasi bermakna.
                </p>
                <div class="flex items-center justify-center mt-8">
                    <div class="inline-flex rounded-full border-2 border-white p-1 bg-transparent divide-x-2 divide-white">
                        <a href="#paket-utama"
                            class="text-white text-xl px-6 py-2 rounded-l-full hover:bg-[#FFB700] hover:text-gray-900 transition-all duration-300">
                            Paket Utama
                        </a>
                        <a href="#paket-pendamping"
                            class="text-white text-xl px-6 py-2 rounded-r-full hover:bg-[#FFB700] hover:text-gray-900 transition-all duration-300">
                            Paket Pendamping
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-14 scroll-mt-28" id="paket-utama">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ chmod 755
                    <span class="text-white">
                        PAKET_UTAMA
                    </span>
                </h1>
            </div>
            <div class="flex flex-col lg:flex-row justify-center items-stretch gap-24 lg:gap-16 mt-20 mb-10 max-w-7xl">
                <div class="relative group flex w-full lg:w-auto justify-center">
                    <div class="absolute -top-14 left-1/2 -translate-x-1/2 z-30">
                        <img src="/assets/sponsor_gold.svg" alt="Gold Sponsor"
                            class="w-36 drop-shadow-2xl
                            transition-transform duration-300 ease-out
                            group-hover:scale-105 group-hover:-translate-y-1">
                    </div>
                    <div
                        class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-3xl
               w-full lg:w-80 border-2 border-yellow-400 shadow-xl p-6
               hover:shadow-2xl lg:hover:scale-105 transition-all duration-300
               relative overflow-hidden flex flex-col">

                        <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-amber-200 rounded-full opacity-10"></div>

                        <div class="font-jersey relative z-10 mt-10">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl md:text-4xl text-amber-900 font-bold">Gold</h1>
                                <span
                                    class="bg-yellow-400 text-yellow-900 text-sm px-3 py-1 rounded-full font-semibold shadow-sm">
                                    POPULER
                                </span>
                            </div>

                            <h2 class="text-lg md:text-xl text-gray-600 mb-10 md:mb-12">
                                Cocok untuk entrepreneur
                            </h2>

                            <div class="relative inline-block w-full">
                                <img src="/assets/char_chicken.svg"
                                    class="absolute -top-10 left-1/2 -translate-x-1/2 w-12
                pointer-events-none select-none drop-shadow-lg">

                                <a href="https://wa.me/+6287718652250?text=Halo%20Kak%2C%20saya%20tertarik%20untuk%20menjalin%20kerja%20sama%20sponsorship%20Paket%20Gold%20pada%20acara%20IFEST%20%2315.%20Mohon%20informasi%20lebih%20lanjut%20terkait%20detail%20dan%20benefit%20yang%20tersedia.%20Terima%20kasih."
                                    target="_blank"
                                    class="relative bg-gradient-to-r from-yellow-500 to-amber-600 text-white
                       p-3 rounded-xl w-full flex justify-center items-center
                       text-lg font-semibold shadow-md
                       hover:from-yellow-600 hover:to-amber-700 hover:shadow-lg
                       transition-all duration-300">
                                    Pilih Paket
                                </a>
                            </div>


                        </div>

                        <hr class="my-6 border-yellow-200">

                        <div class="flex-grow relative z-10">
                            <span class="font-jersey text-base md:text-lg text-amber-900 font-semibold block mb-4">
                                Anda akan mendapatkan:
                            </span>

                            <ul class="space-y-2.5">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Logo di website, poster, sertifikat, after movie & merchandise
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Iklan di sosial media panitia
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Iklan adlibs oleh MC (semua acara)
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Penayangan iklan video & gambar saat acara
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Link website di sosial media
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Platinum Package -->
                <div class="relative group flex w-full lg:w-auto justify-center">
                    <div class="absolute -top-14 left-1/2 -translate-x-1/2 z-30">
                        <img src="/assets/sponsor_platinum.svg" alt="Platinum Sponsor"
                            class="w-36 drop-shadow-2xl
                            transition-transform duration-300 ease-out
                            group-hover:scale-105 group-hover:-translate-y-1">
                    </div>

                    <div
                        class="bg-gradient-to-br from-slate-50 to-gray-50 rounded-3xl
               w-full lg:w-80 border-2 border-slate-400 shadow-xl p-6
               hover:shadow-2xl lg:hover:scale-105 transition-all duration-300
               relative overflow-hidden flex flex-col">
                        <div class="absolute inset-0 pointer-events-none overflow-hidden z-[10000]">
                            <div class="snow snow-1"></div>
                            <div class="snow snow-2"></div>
                            <div class="snow snow-3"></div>
                        </div>

                        <div class="absolute top-0 right-0 w-32 h-32 bg-slate-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-gray-200 rounded-full opacity-15"></div>

                        <div class="font-jersey relative z-10 mt-10">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl md:text-4xl text-slate-800 font-bold">Platinum</h1>
                                <span
                                    class="bg-slate-600 text-white text-sm px-3 py-1 rounded-full font-semibold shadow-sm">
                                    PREMIUM
                                </span>
                            </div>

                            <h2 class="text-lg md:text-xl text-gray-600 mb-10 md:mb-12">
                                Untuk bisnis berkembang
                            </h2>

                            <div class="relative inline-block w-full">
                                <img src="/assets/char_panda.svg"
                                    class="absolute -top-10 left-1/2 -translate-x-1/2 w-12
                pointer-events-none select-none drop-shadow-lg">

                                <a href="https://wa.me/+6287718652250?text=Halo%20Kak%2C%20saya%20tertarik%20untuk%20menjalin%20kerja%20sama%20sponsorship%20Paket%20Platinum%20pada%20acara%20IFEST%20%2315.%20Mohon%20informasi%20lebih%20lanjut%20terkait%20detail%20dan%20benefit%20yang%20tersedia.%20Terima%20kasih."
                                    target="_blank"
                                    class="relative bg-gradient-to-r from-slate-600 to-gray-800 text-white
                       p-3 rounded-xl w-full flex justify-center items-center
                       text-lg font-semibold shadow-md
                       hover:from-slate-700 hover:to-gray-900 hover:shadow-lg
                       transition-all duration-300">
                                    Pilih Paket
                                </a>
                            </div>

                        </div>

                        <hr class="my-6 border-slate-200">

                        <!-- Benefit list -->
                        <div class="flex-grow relative z-10">
                            <span class="font-jersey text-base md:text-xl text-slate-800 font-semibold block mb-4">
                                Anda akan mendapatkan:
                            </span>

                            <ul class="space-y-2.5">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 font-medium leading-tight">
                                        Semua benefit paket <span
                                            class="bg-yellow-300 px-1 rounded font-semibold">Gold</span>
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Logo di jersey panitia & banner (Kotak B)
                                    </span>
                                </li>

                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-slate-600 mr-2.5 mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">
                                        Product placement terbatas di area acara
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Diamond Package -->
                <div class="relative group flex w-full lg:w-auto justify-center">

                    <div class="absolute -top-14 left-1/2 -translate-x-1/2 z-30">
                        <img src="/assets/sponsor_diamond.svg"
                            alt="Diamond Sponsor
                            class="w-36 drop-shadow-2xl
                            transition-transform duration-300 ease-out group-hover:scale-105 group-hover:-translate-y-1">
                    </div>

                    <div
                        class="bg-gradient-to-br from-cyan-50 to-blue-50 rounded-3xl
               w-full lg:w-80 border-2 border-cyan-400 shadow-2xl p-6
               hover:shadow-3xl lg:hover:scale-105 transition-all duration-300
               relative overflow-hidden flex flex-col">

                        <div class="snow-diamond"></div>
                        <div class="snow-diamond"></div>
                        <div class="snow-diamond"></div>
                        <div class="snow-diamond"></div>
                        <div class="snow-diamond"></div>

                        <div class="absolute top-0 right-0 w-36 h-36 bg-cyan-300 rounded-bl-full opacity-25"></div>
                        <div class="absolute -bottom-12 -left-12 w-44 h-44 bg-blue-200 rounded-full opacity-20"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-64 h-64 bg-gradient-to-br from-cyan-100 to-blue-100 rounded-full opacity-10">
                            </div>
                        </div>

                        <div class="font-jersey relative z-10 mt-10">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl md:text-4xl text-cyan-900 font-bold">Diamond</h1>
                                <span
                                    class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white
                           text-sm px-3 py-1 rounded-full font-semibold shadow-md">
                                    TERBAIK
                                </span>
                            </div>

                            <h2 class="text-lg md:text-xl text-gray-600 mb-10 md:mb-12">
                                Paket ultimate & eksklusif
                            </h2>

                            <div class="relative inline-block w-full">
                                <img src="/assets/char_dolphin.svg"
                                    class="absolute -top-10 left-1/2 -translate-x-1/2 w-20
                pointer-events-none select-none drop-shadow-lg">

                                <a href="https://wa.me/+6287718652250?text=Halo%20Kak%2C%20saya%20tertarik%20untuk%20menjalin%20kerja%20sama%20sponsorship%20Paket%20Diamond%20pada%20acara%20IFEST%20%2315.%20Mohon%20informasi%20lebih%20lanjut%20terkait%20detail%20dan%20benefit%20yang%20tersedia.%20Terima%20kasih."
                                    target="_blank"
                                    class="relative bg-gradient-to-r from-cyan-500 to-blue-600 text-white
              p-3 rounded-xl w-full flex justify-center items-center
              text-lg font-semibold shadow-lg
              hover:from-cyan-600 hover:to-blue-700 hover:shadow-xl
              transition-all duration-300">
                                    Pilih Paket
                                </a>
                            </div>

                        </div>

                        <hr class="my-6 border-cyan-200">

                        <!-- Benefit list -->
                        <div class="flex-grow relative z-10">
                            <span class="font-jersey text-base md:text-xl text-cyan-900 font-semibold block mb-4">
                                Anda akan mendapatkan:
                            </span>

                            <ul class="space-y-2.5">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-cyan-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 font-medium leading-tight">Semua benefit paket <span
                                            class="bg-slate-200 p-1 rounded-lg font-semibold">Platinum</span></span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-cyan-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Logo di jersey panitia & banner
                                        (Kotak A - ukuran besar)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-cyan-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Booth stand di semua acara IFEST
                                        #15</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-cyan-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Produksi konten promosi produk</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-cyan-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Promosi di panggung 15 menit (semua
                                        acara)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden scroll-mt-16" id="paket-pendamping">>
        <img src="/assets/hum_cat.png" class="absolute w-full h-full object-cover z-0" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10 min-h-screen">
            <div>
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ chmod 777
                    <span class="text-white">
                        PAKET_PENDAMPING
                    </span>
                </h1>
            </div>
            <div class="flex flex-col lg:flex-row justify-center items-stretch gap-10 lg:gap-16 my-8 lg:my-10 max-w-7xl">
                <!-- Paket A -->
                <div class="group flex w-full lg:w-auto">
                    <div
                        class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl w-full lg:w-80 border-2 border-emerald-400 shadow-xl p-6 hover:shadow-2xl lg:hover:scale-105 transition-all duration-300 relative overflow-hidden flex flex-col">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-teal-200 rounded-full opacity-10"></div>

                        <div class="font-jersey relative z-10">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl md:text-4xl text-emerald-900 font-bold">Paket A</h1>
                                <span
                                    class="bg-emerald-500 text-white text-sm px-3 py-1 rounded-full font-semibold shadow-sm">TERLENGKAP</span>
                            </div>
                            <h2 class="text-lg md:text-xl text-gray-600 mb-6 md:mb-10">Solusi promosi maksimal</h2>

                            <a href="https://wa.me/+6287718652250?text=Halo%20Kak%2C%20saya%20tertarik%20untuk%20menjalin%20kerja%20sama%20sponsorship%20Paket%20A%20pada%20acara%20IFEST%20%2315.%20Mohon%20informasi%20lebih%20lanjut%20terkait%20detail%20dan%20benefit%20yang%20tersedia.%20Terima%20kasih."
                                target="_blank"
                                class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white p-3 rounded-xl w-full flex justify-center items-center text-lg hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 font-semibold shadow-md hover:shadow-lg">
                                Pilih Paket
                            </a>
                        </div>

                        <hr class="my-6 border-emerald-200">

                        <div class="flex-grow">
                            <span class="font-jersey text-base md:text-xl text-emerald-900 font-semibold block mb-4">Anda
                                akan mendapatkan:</span>

                            <ul class="space-y-2.5">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-emerald-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Posting produk/makanan oleh seluruh
                                        anggota IFEST#15</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-emerald-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Penjualan produk/makanan saat acara
                                        IFEST#15</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-emerald-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Iklan adlibs oleh MC (semua acara
                                        IFEST#15)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-emerald-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Pencantuman link Website/Instagram di
                                        sosial media</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-emerald-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Produk dapat dijual oleh panitia
                                        (sesuai kesepakatan)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Paket B -->
                <div class="group flex w-full lg:w-auto">
                    <div
                        class="bg-gradient-to-br from-violet-50 to-purple-50 rounded-3xl w-full lg:w-80 border-2 border-violet-400 shadow-xl p-6 hover:shadow-2xl lg:hover:scale-105 transition-all duration-300 relative overflow-hidden flex flex-col">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-violet-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-purple-200 rounded-full opacity-15"></div>

                        <div class="font-jersey relative z-10">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl md:text-4xl text-violet-900 font-bold">Paket B</h1>
                                <span
                                    class="bg-violet-500 text-white text-sm px-3 py-1 rounded-full font-semibold shadow-sm">STANDAR</span>
                            </div>
                            <h2 class="text-lg md:text-xl text-gray-600 mb-6 md:mb-10">Promosi digital menyeluruh</h2>

                            <a href="https://wa.me/+6287718652250?text=Halo%20Kak%2C%20saya%20tertarik%20untuk%20menjalin%20kerja%20sama%20sponsorship%20Paket%20B%20pada%20acara%20IFEST%20%2315.%20Mohon%20informasi%20lebih%20lanjut%20terkait%20detail%20dan%20benefit%20yang%20tersedia.%20Terima%20kasih."
                                target="_blank"
                                class="bg-gradient-to-r from-violet-500 to-purple-600 text-white p-3 rounded-xl w-full flex justify-center items-center text-lg hover:from-violet-600 hover:to-purple-700 transition-all duration-300 font-semibold shadow-md hover:shadow-lg">
                                Pilih Paket
                            </a>
                        </div>

                        <hr class="my-6 border-violet-200">

                        <div class="flex-grow">
                            <span class="font-jersey text-base md:text-xl text-violet-900 font-semibold block mb-4">Anda
                                akan mendapatkan:</span>

                            <ul class="space-y-2.5">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-violet-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Posting produk/makanan oleh seluruh
                                        anggota IFEST#15</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-violet-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Iklan adlibs oleh MC (semua acara
                                        IFEST#15)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-violet-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Pencantuman link Website/Instagram di
                                        sosial media</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Paket C -->
                <div class="group flex w-full lg:w-auto">
                    <div
                        class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-3xl w-full lg:w-80 border-2 border-orange-400 shadow-xl p-6 hover:shadow-2xl lg:hover:scale-105 transition-all duration-300 relative overflow-hidden flex flex-col">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-300 rounded-bl-full opacity-20"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-amber-200 rounded-full opacity-15"></div>

                        <div class="font-jersey relative z-10">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl md:text-4xl text-orange-900 font-bold">Paket C</h1>
                                <span
                                    class="bg-orange-500 text-white text-sm px-3 py-1 rounded-full font-semibold shadow-sm">HEMAT</span>
                            </div>
                            <h2 class="text-lg md:text-xl text-gray-600 mb-6 md:mb-10">Paket starter terjangkau</h2>

                            <a href="https://wa.me/+6287718652250?text=Halo%20Kak%2C%20saya%20tertarik%20untuk%20menjalin%20kerja%20sama%20sponsorship%20Paket%20C%20pada%20acara%20IFEST%20%2315.%20Mohon%20informasi%20lebih%20lanjut%20terkait%20detail%20dan%20benefit%20yang%20tersedia.%20Terima%20kasih."
                                target="_blank"
                                class="bg-gradient-to-r from-orange-500 to-amber-600 text-white p-3 rounded-xl w-full flex justify-center items-center text-lg hover:from-orange-600 hover:to-amber-700 transition-all duration-300 font-semibold shadow-md hover:shadow-lg">
                                Pilih Paket
                            </a>
                        </div>

                        <hr class="my-6 border-orange-200">

                        <div class="flex-grow">
                            <span class="font-jersey text-base md:text-xl text-orange-900 font-semibold block mb-4">Anda
                                akan mendapatkan:</span>

                            <ul class="space-y-2.5">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-orange-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Iklan adlibs oleh MC (2 acara
                                        IFEST#15)</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-orange-600 mr-2.5 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-gray-700 leading-tight">Pencantuman link Website/Instagram di
                                        sosial media</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="font-jersey text-white text-center mt-28 mb-10">
                <h2 class="text-5xl md:text-6xl lg:text-7xl [filter:drop-shadow(0_0_10px_#E144BD)]">Tertarik?</h2>
                <h2 class="text-5xl md:text-6xl lg:text-7xl [filter:drop-shadow(0_0_10px_#E144BD)]">Mari lihat detailnya
                    lebih
                    lanjut!
                </h2>
                <div class="flex flex-col justify-center items-center md:flex-row gap-4 lg:gap-6 mt-5 lg:mt-8">
                    <a href="https://drive.google.com/drive/folders/1bcktnf7c1LnY_umuFfvsilVpd08OZ_rq" target="_blank"
                        class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                        <img src="/assets/btn_prop_kreatif.svg" class="w-64" alt="Button">
                    </a>
                </div>
            </div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10 mb-10">
            <div class="mt-10">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ cd <span
                        class="text-white">CONTACT_PERSON</span>
                </h1>
            </div>

            <div class="mt-16 mx-5 gap-10 md:gap-28 lg:gap-36 flex flex-col md:flex-row items-center justify-center">
                <a href="https://wa.me/+6281294148768" target="_blank"
                    class="transition-transform duration-300 hover:scale-105 hover:rotate-6 md:hover:-rotate-6 hover:drop-shadow-lg">
                    <img src="/assets/ct_alegra.svg" alt="" class="w-56 lg:w-64">
                </a>
                <a href="https://wa.me/+6287718652250" target="_blank"
                    class="transition-transform duration-300 hover:scale-105 hover:-rotate-6 md:hover:rotate-6 hover:drop-shadow-lg">
                    <img src="/assets/ct_marcel.svg" alt="" class="w-56 lg:w-64">
                </a>
            </div>
        </div>
    </section>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .snow {
            position: absolute;
            top: -10%;
            width: 200%;
            height: 200%;
            background-image:
                radial-gradient(4px 4px at 30px 40px, rgba(190, 190, 195, 0.9), transparent),
                radial-gradient(3px 3px at 80px 120px, rgba(160, 160, 165, 0.8), transparent),
                radial-gradient(5px 5px at 150px 60px, rgba(210, 210, 215, 0.85), transparent),
                radial-gradient(3px 3px at 200px 180px, rgba(170, 170, 175, 0.75), transparent),
                radial-gradient(4px 4px at 250px 100px, rgba(200, 200, 205, 0.9), transparent);
            background-repeat: repeat;
            background-size: 300px 300px;
            /* jarak antar partikel */
            animation: snowFall linear infinite;
            opacity: 0.75;
        }

        .snow-diamond {
            position: absolute;
            top: -20%;
            left: -20%;
            width: 200%;
            height: 240%;
            pointer-events: none;

            background-image:
                radial-gradient(6px 6px at 40px 60px, rgba(255, 255, 255, 1), transparent),
                radial-gradient(5px 5px at 120px 180px, rgba(200, 235, 255, 0.95), transparent),
                radial-gradient(7px 7px at 200px 100px, rgba(220, 240, 255, 0.9), transparent),
                radial-gradient(4px 4px at 300px 220px, rgba(180, 220, 255, 0.9), transparent),
                radial-gradient(8px 8px at 160px 260px, rgba(255, 255, 255, 1), transparent);

            background-repeat: repeat;
            background-size: 320px 320px;

            opacity: 1;

            filter: drop-shadow(0 0 6px rgba(180, 220, 255, 0.9)) drop-shadow(0 0 12px rgba(255, 255, 255, 0.6));

            animation: snowFall 14s linear infinite, sparkle 2.5s ease-in-out infinite alternate;
        }


        .snow-1 {
            animation-duration: 18s;
        }

        .snow-2 {
            animation-duration: 25s;
            opacity: 0.4;
        }

        .snow-3 {
            animation-duration: 35s;
            opacity: 0.3;
        }

        @keyframes snowFall {
            0% {
                transform: translateY(-10%) translateX(0);
            }

            100% {
                transform: translateY(50%) translateX(-5%);
            }
        }

        @keyframes sparkle {
            from {
                opacity: 0.75;
            }

            to {
                opacity: 1;
            }
        }
    </style>
@endsection

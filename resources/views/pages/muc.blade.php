@extends('layouts.main')

@section('title')
    MUC
@endsection

@section('content')
    @php
        use Carbon\Carbon;

        $start = config('events.muc.start');
        $end = config('events.muc.end');
        $now = Carbon::now('Asia/Jakarta');
    @endphp

    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hill.svg" class="absolute w-full h-full object-cover z-0"" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10 ">
            <div
                class="font-jersey my-12 lg:my-28 flex flex-col md:flex-row items-center md:items-start justify-between gap-10">
                <!-- KIRI -->
                <div class="flex flex-col items-center text-center w-full lg:w-1/2">
                    <div class="lg:hidden relative w-full flex justify-center mb-10">
                        <img src="/assets/muc_shadow.svg" alt=""
                            class="w-60 absolute bottom-0 left-1/2 -translate-x-1/2 z-0">
                        <div class="w-32 relative z-10">
                            <img src="/assets/muc_item.svg" alt=""
                                class="w-full -translate-y-1/2 animate-bounce [animation-duration:5s]">
                        </div>
                    </div>

                    <h1 class="text-white text-5xl lg:text-7xl [filter:drop-shadow(0_0_10px_#06FCFE)] leading-tight">
                        Mobile UI/UX <br />
                        <span>Competition</span>
                    </h1>

                    <div class="flex gap-4 md:gap-8 mt-5 lg:mt-10 justify-center">
                        <div class="flex flex-col items-center">
                            <div id="cd-hours" class="text-6xl lg:text-7xl text-white font-bold tracking-wider"
                                style="text-shadow: 0 0 20px rgba(255,255,255,0.5)">00</div>
                            <div class="text-white text-xl md:text-2xl mt-1">JAM</div>
                        </div>

                        <div class="text-5xl md:text-6xl lg:text-7xl text-white font-bold self-start">:</div>

                        <div class="flex flex-col items-center">
                            <div id="cd-minutes" class="text-6xl lg:text-7xl text-white font-bold tracking-wider"
                                style="text-shadow: 0 0 20px rgba(255,255,255,0.5)">00</div>
                            <div class="text-white text-xl md:text-2xl mt-1">MENIT</div>
                        </div>

                        <div class="text-5xl md:text-6xl lg:text-7xl text-white font-bold self-start">:</div>

                        <div class="flex flex-col items-center">
                            <div id="cd-seconds" class="text-6xl lg:text-7xl text-white font-bold tracking-wider"
                                style="text-shadow: 0 0 20px rgba(255,255,255,0.5)">00</div>
                            <div class="text-white text-xl md:text-2xl mt-1">DETIK</div>
                        </div>
                    </div>

                    <div class="flex mt-3 gap-3 items-center justify-center">
                        <div class="flex mt-3 gap-3 items-center justify-center">
                            <img id="cd-icon" src="/assets/deadtime.svg" alt="" class="w-5 lg:w-6">
                            <h3 id="cd-label" class="font-jersey text-xl lg:text-2xl text-[#DB282F]"></h3>
                        </div>
                    </div>

                    <div class="flex flex-col items-center md:flex-row gap-4 lg:gap-6 mt-5 lg:mt-10">
                        <a href="https://drive.google.com/file/d/1AZcymO9-PX-CIDlXpxLzL3k-BjpJXYJA/view?usp=drivesdk"
                            target="_blank" class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                            <img src="/assets/btn_download_rb.svg" class="w-64" alt="Button">
                        </a>
                        <a href="/register" class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                            <img src="/assets/btn_daftar_detail.svg" class="w-[9rem]" alt="Button">
                        </a>
                    </div>
                </div>

                <!-- KANAN -->
                <div
                    class="hidden lg:block relative bg-[#000328] border w-1/2 border-[#06FCFE] font-jersey text-white pt-20 pb-5 rounded-3xl self-end">
                    <img src="/assets/muc_shadow.svg" alt=""
                        class="w-80 absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 z-0">

                    <div class="w-32 absolute -top-10 left-1/2 -translate-x-1/2 -translate-y-2/3 z-10">
                        <img src="/assets/muc_item.svg" alt=""
                            class="w-full animate-bounce [animation-duration:5s]">
                    </div>

                    <p class="text-xl text-center my-5 mx-10">
                        <span class="text-[#06FCFE]">Mobile UI/UX Competition </span> kompetisi yang berfokus pada
                        perancangan tampilan serta pengalaman
                        pengguna aplikasi digital berbasis mobile. Mengangkat tema <span class="text-[#06FCFE]">“Beyond
                            Restriction Towards Greater
                            Innovation”</span>, kompetisi ini mengajak siswa/i untuk menciptakan desain aplikasi yang
                        inovatif,
                        inklusif, dan fungsional guna membantu anak-anak tunawicara dan tunarungu dalam mendukung proses
                        komunikasi serta pembelajaran sehari-hari.
                    </p>
                </div>


            </div>
            <div class="lg:hidden mt-5 flex flex-col items-center justify-center mx-auto">
                <h2 class="font-jersey text-4xl text-center text-white">
                    Tentang <span class="text-[#06FCFE] [filter:drop-shadow(0_0_15px_#FFFFFF)]">MUC</span>
                </h2>
                <div class="bg-[#000328] max-w-2xl border border-[#A1A4C5] font-jersey text-white rounded-2xl mt-8">
                    <p class="text-lg text-center py-8 px-5">
                        <span class="text-[#06FCFE]">Mobile UI/UX Competition </span> kompetisi yang berfokus pada
                        perancangan tampilan serta pengalaman
                        pengguna aplikasi digital berbasis mobile. Mengangkat tema <span class="text-[#06FCFE]">“Beyond
                            Restriction Towards Greater
                            Innovation”</span>, kompetisi ini mengajak siswa/i untuk menciptakan desain aplikasi yang
                        inovatif,
                        inklusif, dan fungsional guna membantu anak-anak tunawicara dan tunarungu dalam mendukung proses
                        komunikasi serta pembelajaran sehari-hari.
                    </p>
                </div>
            </div>
            <img src="/assets/arrow_d.svg" class="mx-auto flex mt-16 w-20" alt="Arrow">
        </div>
    </section>
    <section class="w-full  bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover [transform:scaleX(-1)]  z-0"
            alt="Star">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div>
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ sudo apt install
                    <span class="text-white">MEMORIES</span>
                </h1>
                <div class="overflow-hidden mt-10">
                    <div class="flex gap-5 animate-marquee">
                        <!-- Set pertama -->
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/PGdPPkBN/IMG-0080.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/sXjnGxt/DSCN3441.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/W4zT2yfr/C0501T01.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/B2DDz4bD/IMG-0092.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/WWXX1D93/DSCN3432.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>

                        <!-- Set kedua (duplikasi) -->
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/PGdPPkBN/IMG-0080.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/sXjnGxt/DSCN3441.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/W4zT2yfr/C0501T01.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/B2DDz4bD/IMG-0092.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                        <div
                            class="bg-white w-48 md:w-64 h-36 md:h-48 rounded-sm flex justify-center items-center overflow-hidden flex-shrink-0">
                            <img src="https://i.ibb.co.com/WWXX1D93/DSCN3432.jpg" alt=""
                                class="w-full h-full object-cover drop-shadow-xl blur-sm transition-all duration-500"
                                onload="this.classList.remove('blur-sm')">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-20 md:mt-28">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ code
                    <span class="text-white">TIMELINE</span>.txt
                </h1>

                <div class="my-10 lg:mt-40 lg:mb-28 flex flex-col items-center gap-4">
                    <!-- Mobile View Flags -->
                    <img src="/assets/flag.svg" alt="Flag" class="lg:hidden flex-shrink-0 w-16 mb-5">

                    <!-- Desktop: Full Width Container -->
                    <div class="w-full relative">
                        <!-- Desktop Left Flag - Paling Ujung -->
                        <img src="/assets/flag.svg" alt="Flag"
                            class="hidden lg:block absolute left-0 top-1/2 -translate-y-1/2 w-16 z-10">

                        <!-- Desktop Right Flag - Paling Ujung -->
                        <img src="/assets/flag.svg" alt="Flag"
                            class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 w-16 z-10">

                        <!-- Mobile View -->
                        <div class="lg:hidden flex overflow-x-auto gap-10 w-full px-4 custom-scrollbar p-3">
                            <div class="flex flex-col items-center text-center font-jersey flex-shrink-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#EA7078] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    1</div>
                                <h2 class="text-3xl text-[#EA7078] whitespace-nowrap">09 Feb - 13 Mar 26</h2>
                                <h3 class="text-xl text-[#1EC6C4] whitespace-nowrap">📌 Website <br> IFEST #14</h3>
                                <div class="flex gap-2">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/diamond.svg" alt="" class="w-10">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                </div>
                                <h3 class="text-xl text-white whitespace-nowrap">Pendaftaran & <br> Pengumpulan
                                    Karya</h3>
                            </div>

                            <div class="flex flex-col items-center text-center font-jersey flex-shrink-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#E9C481] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    2</div>
                                <h2 class="text-3xl text-[#E9C481] whitespace-nowrap">14 - 16 Mar 26</h2>
                                <h3 class="text-xl text-[#1EC6C4] whitespace-nowrap">📌 Dilaksanakan <br>Online</h3>
                                <div class="flex gap-2">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/diamond.svg" alt="" class="w-10">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                </div>
                                <h3 class="text-xl text-white whitespace-nowrap">Seleksi & <br>Penilaian</h3>
                            </div>

                            <div class="flex flex-col items-center text-center font-jersey flex-shrink-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CE7DD1] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    3</div>
                                <h2 class="text-3xl text-[#CE7DD1] whitespace-nowrap">17 Mar 26</h2>
                                <h3 class="text-xl text-[#1EC6C4] whitespace-nowrap">📌 Instagram & Web <br>IFEST #14</h3>
                                <div class="flex gap-2">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/diamond.svg" alt="" class="w-10">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                </div>
                                <h3 class="text-xl text-white whitespace-nowrap">Pengumuman <br>Finalis</h3>
                            </div>

                            <div class="flex flex-col items-center text-center font-jersey flex-shrink-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#EA7078] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    4</div>
                                <h2 class="text-3xl text-[#EA7078] whitespace-nowrap">17 Mar 26</h2>
                                <h3 class="text-xl text-[#1EC6C4] whitespace-nowrap">📌 Online <br>Teams Meeting</h3>
                                <div class="flex gap-2">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/diamond.svg" alt="" class="w-10">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                </div>
                                <h3 class="text-xl text-white whitespace-nowrap">Technical <br> Meeting</h3>
                            </div>

                            <div class="flex flex-col items-center text-center font-jersey flex-shrink-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#E9C481] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                    5</div>
                                <h2 class="text-3xl text-[#E9C481] whitespace-nowrap">27 Mar 26</h2>
                                <h3 class="text-lg text-[#1EC6C4] whitespace-nowrap">📌 Lobby FBE Gedung
                                    <br>
                                    St. Bonaventura UAJY
                                </h3>
                                <div class="flex gap-2">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/diamond.svg" alt="" class="w-10">
                                    <img src="/assets/coin.svg" alt="" class="w-6 lg:w-auto">
                                    <img src="/assets/coin.svg" alt="" class="w-6 mb-10 lg:w-auto">
                                </div>
                                <h3 class="text-xl text-white whitespace-nowrap">Pameran <br>Produk</h3>
                            </div>
                        </div>

                        <!-- Desktop View - Timeline Container -->
                        <div class="hidden lg:flex flex-col gap-52 mx-auto max-w-5xl">
                            <!-- Baris Pertama -->
                            <div class="flex gap-3 lg:gap-5 items-center justify-center relative">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <div class="relative flex flex-col items-center">
                                    <div
                                        class="absolute -top-28 left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                        <div
                                            class="w-8 h-8 rounded-full bg-[#EA7078] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                            1</div>
                                        <h2 class="text-2xl lg:text-3xl text-[#EA7078]">09 Feb - 13 Mar 26</h2>
                                        <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Web IFEST #14</h3>
                                        <h3 class="text-sm lg:text-2xl text-white mt-8 lg:mt-16">Pendaftaran & <br>
                                            Pengumpulan Karya</h3>
                                    </div>
                                    <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto">
                                </div>
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <div class="relative flex flex-col items-center">
                                    <div
                                        class="absolute -top-28 left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                        <div
                                            class="w-8 h-8 rounded-full bg-[#E9C481] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                            2</div>
                                        <h2 class="text-3xl lg:text-4xl text-[#E9C481]">14 - 16 Mar 26</h2>
                                        <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Dilaksanakan Online</h3>
                                        <h3 class="text-sm lg:text-2xl text-white mt-8 lg:mt-16">Seleksi &<br>Penilaian
                                        </h3>
                                    </div>
                                    <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto">
                                </div>
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <div class="relative flex flex-col items-center">
                                    <div
                                        class="absolute -top-28 left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                        <div
                                            class="w-8 h-8 rounded-full bg-[#CE7DD1] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                            3</div>
                                        <h2 class="text-3xl lg:text-4xl text-[#CE7DD1]">17 Mar 26</h2>
                                        <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Instagram & Web IFEST #14
                                        </h3>
                                        <h3 class="text-sm lg:text-2xl text-white mt-8 lg:mt-16">Pengumuman <br>Finalis
                                        </h3>
                                    </div>
                                    <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto">
                                </div>
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto">
                            </div>

                            <!-- Baris Kedua -->
                            <div class="flex gap-3 lg:gap-5 items-center justify-center relative">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <div class="relative flex flex-col items-center">
                                    <div
                                        class="absolute -top-28 left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                        <div
                                            class="w-8 h-8 rounded-full bg-[#CE7DD1] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                            4</div>
                                        <h2 class="text-3xl lg:text-4xl text-[#CE7DD1]">17 Mar 26</h2>
                                        <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Online <br>Teams Meeting
                                        </h3>
                                        <h3 class="text-sm lg:text-2xl text-white mt-8 lg:mt-16">Technical <br> Meeting
                                        </h3>
                                    </div>
                                    <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto mt-8">
                                </div>
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <div class="relative flex flex-col items-center">
                                    <div
                                        class="absolute -top-28 left-1/2 -translate-x-1/2 font-jersey text-center whitespace-nowrap">
                                        <div
                                            class="w-8 h-8 rounded-full bg-[#EA7078] flex items-center justify-center text-[#030841] text-xl font-bold mx-auto mb-2">
                                            5</div>
                                        <h2 class="text-3xl lg:text-4xl text-[#EA7078]">27 Mar 26</h2>
                                        <h3 class="text-sm lg:text-xl text-[#1EC6C4]">📌 Lobby FBE Gedung<br> St.
                                            Bonaventura UAJY</h3>
                                        <h3 class="text-sm lg:text-2xl text-white mt-8 lg:mt-16">Pameran <br>Produk
                                        </h3>
                                    </div>
                                    <img src="/assets/diamond.svg" alt="" class="w-8 lg:w-auto mt-8">
                                </div>
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                                <img src="/assets/coin.svg" alt="" class="w-8 lg:w-auto mt-8">
                            </div>
                        </div>
                    </div>

                    <!-- Mobile View Bottom Flag -->
                    <img src="/assets/flag.svg" alt="Flag" class="lg:hidden flex-shrink-0 w-16 mt-5">
                </div>
            </div>
        </div>
    </section>
    <section class="w-full bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0 [transform:scaleX(-1)]"
            alt="Star">
        <img src="/assets/hill_2.svg" class="absolute w-full h-full object-cover z-10"" alt="Hill">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ nano
                <span class="text-white">PRIZES</span>.sql
            </h1>
            <div class="mt-16 md:mt-0 flex flex-col md:flex-row items-center justify-center gap-14 lg:gap-48">
                <div class="flex flex-col order-2 md:order-1 mt-0 md:mt-28">
                    <img src="/assets/juara_2.svg" alt="" class="w-32 lg:w-40 mx-auto">
                    <div class="font-jersey text-white">
                        <h2 class="text-center my-2 text-2xl lg:text-3xl">JUARA 2</h2>
                        <h3 class="text-center text-2xl lg:text-3xl">💰 Rp1.000.000,00</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🏆 Trofi</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🔖 e-Certificate</h3>
                    </div>
                </div>

                <div class="flex flex-col order-1 md:order-2">
                    <img src="/assets/juara_1.svg" alt="" class="w-32 lg:w-40 mx-auto">
                    <div class="font-jersey text-white">
                        <h2 class="text-center my-2 text-2xl lg:text-3xl">JUARA 1</h2>
                        <h3 class="text-center text-2xl lg:text-3xl">💰 Rp2.000.000,00</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🏆 Trofi</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🔖 e-Certificate</h3>
                    </div>
                </div>

                <div class="flex flex-col order-3 mt-0 md:mt-44">
                    <img src="/assets/juara_3.svg" alt="" class="w-32 lg:w-40 mx-auto">
                    <div class="font-jersey text-white">
                        <h2 class="text-center my-2 text-2xl lg:text-3xl">JUARA 3</h2>
                        <h3 class="text-center text-2xl lg:text-3xl">💰 Rp500.000,00</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🏆 Trofi</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🔖 e-Certificate</h3>
                    </div>
                </div>
            </div>

            <div class="mt-14 md:mt-0 flex justify-center">
                <div class="flex flex-col items-center">
                    <img src="/assets/juara_favorit.svg" alt="" class="w-28 lg:w-32 mx-auto">
                    <div class="font-jersey text-white">
                        <h2 class="text-center my-2 text-2xl lg:text-3xl">⭐ JUARA FAVORIT ⭐</h2>
                        <h3 class="text-center text-2xl lg:text-3xl">💰 Rp200.000,00</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🏆 Trofi</h3>
                        <h3 class="text-center text-xl lg:text-2xl">+ 🔖 e-Certificate</h3>
                    </div>
                </div>
            </div>

            <div class="font-jersey text-white text-center mt-28 md:mt-40 mb-10">
                <h2 class="text-5xl md:text-6xl lg:text-7xl [filter:drop-shadow(0_0_10px_#06FCFE)]">Tertarik?</h2>
                <h2 class="text-5xl md:text-6xl lg:text-7xl [filter:drop-shadow(0_0_10px_#06FCFE)]">Ayo segera daftar!
                </h2>
                <div class="flex flex-col justify-center items-center md:flex-row gap-4 lg:gap-6 mt-5 lg:mt-8">
                    <a href="https://drive.google.com/file/d/1AZcymO9-PX-CIDlXpxLzL3k-BjpJXYJA/view?usp=drivesdk"
                        target="_blank" class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                        <img src="/assets/btn_download_rb.svg" class="w-64" alt="Button">
                    </a>
                    <a href="/register" class="transition-transform duration-300 hover:scale-105 hover:drop-shadow-lg">
                        <img src="/assets/btn_daftar_detail.svg" class="w-[9rem]" alt="Button">
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="w-full min-h-screen bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/cloud.svg" class="absolute w-full h-auto object-cover bottom-0" alt="">
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ cd <span
                        class="text-white">CONTACT_PERSON</span>
                </h1>
            </div>

            <div class="mt-16 mx-5 gap-10 md:gap-28 lg:gap-36 flex flex-col md:flex-row items-center justify-center">
                <a href="https://wa.me/+6282342311551" target="_blank"
                    class="transition-transform duration-300 hover:scale-105 hover:rotate-6 md:hover:-rotate-6 hover:drop-shadow-lg">
                    <img src="/assets/ct_clarence.svg" alt="" class="w-56 lg:w-64">
                </a>
                <a href="https://wa.me/+6282247125797" target="_blank"
                    class="transition-transform duration-300 hover:scale-105 hover:-rotate-6 md:hover:rotate-6 hover:drop-shadow-lg">
                    <img src="/assets/ct_justin.svg" alt="" class="w-56 lg:w-64">
                </a>
            </div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ ./<span class="text-white">FAQ</span>
                </h1>
            </div>

            @php
                $faqs = [
                    [
                        'q' => 'Apakah wadah yang digunakan untuk men-design bebas?',
                        'a' => 'Iya, bebas apa aja kok.',
                    ],
                    [
                        'q' => 'Apakah guru pendamping bakal ikut menemani kita saat pameran nanti kak?',
                        'a' => 'Iya, guru pendamping juga diundang untuk menemani kalian!',
                    ],
                    [
                        'q' => 'Satu tim isinya berapa?',
                        'a' => 'Satu tim isinya minimal 1 orang dan maksimal 2 yaa.',
                    ],
                    [
                        'q' => 'Referensi untuk desain apakah dibebaskan?',
                        'a' => 'Diperbolehkan darimana saja asal sesuai dengan tema dan orisinil!',
                    ],
                    [
                        'q' => 'Apa saja yang akan menjadi poin penilaian?',
                        'a' =>
                            'Layout yang unik, Kesesuaian dengan tema, dan fungsionalitas aplikasi sangat diperhatikan!',
                    ],
                ];
            @endphp

            <div class="mt-10 mb-12 mx-5 gap-8 flex flex-col">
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
                                {{ $index === 0 ? '−' : '+' }}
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

        const start = new Date(@json($start->toIso8601String())).getTime();
        const end = new Date(@json($end->toIso8601String())).getTime();

        const hoursEl = document.getElementById('cd-hours');
        const minutesEl = document.getElementById('cd-minutes');
        const secondsEl = document.getElementById('cd-seconds');
        const labelEl = document.getElementById('cd-label');
        const iconEl = document.getElementById('cd-icon');

        function updateCountdown() {
            const now = new Date().getTime();

            let targetTime;
            let labelText = '';
            let colorClass = 'text-[#DB282F]';
            let iconSrc = '/assets/deadtime.svg';

            if (now < start) {
                targetTime = start;
                labelText = 'Dibuka ' + new Date(start).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) + ' WIB';
                colorClass = 'text-green-500';
                iconSrc = '/assets/deadtime_g.svg';
            } else if (now >= start && now <= end) {
                targetTime = end;
                labelText = 'Ditutup ' + new Date(end).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) + ' WIB';
                iconSrc = '/assets/deadtime.svg';
            } else {
                targetTime = null;
                labelText = 'Ditutup ' + new Date(end).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) + ' WIB';
                iconSrc = '/assets/deadtime.svg';
                hoursEl.innerText = '00';
                minutesEl.innerText = '00';
                secondsEl.innerText = '00';
            }

            labelEl.innerText = labelText;
            labelEl.className = 'font-jersey text-xl lg:text-2xl ' + colorClass;
            iconEl.src = iconSrc;

            if (targetTime) {
                const diff = targetTime - now;
                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                hoursEl.innerText = String(hours).padStart(2, '0');
                minutesEl.innerText = String(minutes).padStart(2, '0');
                secondsEl.innerText = String(seconds).padStart(2, '0');
            }
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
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
            animation: marquee 30s linear infinite;
            will-change: transform;
        }

        .animate-marquee:hover {
            animation-play-state: paused;
        }

        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin: 0 20px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        /* Firefox */
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.5) rgba(255, 255, 255, 0.1);
        }
    </style>
@endsection

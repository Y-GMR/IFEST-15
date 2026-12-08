@extends('layouts.main')

@section('title')
    Gallery
@endsection

@section('content')
    <section class="w-full bg-[#030841] relative overflow-hidden" x-data="{
        showModal: false,
        currentImage: '',
        currentTitle: '',
        currentDesc: '',
        openModal(image, title, desc) {
            this.currentImage = image;
            this.currentTitle = title;
            this.currentDesc = desc;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
        }
    }">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/bg/cloud.svg" class="absolute top-16 left-0 w-40 md:w-96 z-0" alt="Cloud">
        <img src="/assets/bg/cloud.svg" class="absolute top-28 right-0 w-40 md:w-96 [transform:scaleX(-1)] z-0"
            alt="Cloud">
        <img src="/assets/hill_2.svg" class="absolute w-full h-full object-cover z-0" alt="Hill">

        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div class="mt-10 text-center font-jersey">
                <h1 class="text-5xl md:text-7xl bg-gradient-to-r from-[#5430B7] to-[#E251B6] bg-clip-text text-transparent">
                    GALERI
                </h1>
                <p class="text-[#BDBAC6] text-lg md:text-xl mt-2">
                    Potret momen dari setiap rangkaian acara.
                </p>
                <div class="flex items-center justify-center mt-8">
                    <div class="inline-flex rounded-full border-2 border-white p-1 bg-transparent divide-x-2 divide-white">
                        <a href="#muc"
                            class="text-white text-lg px-6 py-2 rounded-l-full hover:bg-[#FFB700] hover:text-gray-900 transition-all duration-300">
                            MUC
                        </a>
                        <a href="#wdc"
                            class="text-white text-lg px-6 py-2 hover:bg-[#FFB700] hover:text-gray-900 transition-all duration-300">
                            WDC
                        </a>
                        <a href="#workshop"
                            class="text-white text-lg px-6 py-2 rounded-r-full hover:bg-[#FFB700] hover:text-gray-900 transition-all duration-300">
                            Workshop
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-14 scroll-mt-28" id="muc">
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ open
                    <span class="text-white">MUC.jpeg</span>
                </h1>

                <div class="mt-10 pb-16">
                    <div class="columns-1 md:columns-2 lg:columns-3 gap-5 space-y-5">

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[8/5]"
                            @click="openModal('https://i.ibb.co.com/PGdPPkBN/IMG-0080.jpg', 'Foto bersama juri dan finalis', 'Juri dan finalis berfoto bersama.')">
                            <img src="https://i.ibb.co.com/PGdPPkBN/IMG-0080.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">01 • Foto bersama</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Foto bersama juri dan finalis
                                    </h3>
                                    <p class="text-gray-300 text-md">Juri dan finalis berfoto bersama.</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://i.ibb.co.com/W4zT2yfr/C0501T01.jpg', 'Peserta menunjukkan karya', 'Peserta memamerkan karya mereka.')">
                            <img src="https://i.ibb.co.com/W4zT2yfr/C0501T01.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">02 • Karya peserta</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Peserta menunjukkan karya
                                    </h3>
                                    <p class="text-gray-300 text-md">Peserta memamerkan karya mereka.</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://i.ibb.co.com/sXjnGxt/DSCN3441.jpg', 'Karya Lorem Ipsum', 'Lorem Ipsum menunjukkan karya')">
                            <img src="https://i.ibb.co.com/sXjnGxt/DSCN3441.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">03 • Tim Lorem Ipsum</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Karya Lorem Ipsum</h3>
                                    <p class="text-gray-300 text-md">Lorem Ipsum menunjukkan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://i.ibb.co.com/WWXX1D93/DSCN3432.jpg', 'Karya Babaswawa', 'Babaswawa menunjukkan karya')">
                            <img src="https://i.ibb.co.com/WWXX1D93/DSCN3432.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">04 • Tim Babaswawa</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Karya Babaswawa</h3>
                                    <p class="text-gray-300 text-md">Babaswawa menunjukkan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://i.ibb.co.com/N69X5sVB/C0449T01.jpg', 'Presentasi karya', 'Peserta mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/N69X5sVB/C0449T01.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">05 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Peserta mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[8/5]"
                            @click="openModal('https://i.ibb.co.com/m5sYs866/C0392T01.jpg', 'Peserta Finalis', 'Para peserta finalis MUC')">
                            <img src="https://i.ibb.co.com/m5sYs866/C0392T01.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">06 • Finalis</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Peserta Finalis</h3>
                                    <p class="text-gray-300 text-md">Para peserta finalis MUC</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://i.ibb.co.com/DDcYvXg1/C0452T01.jpg', 'Presentasi karya', 'Peserta mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/DDcYvXg1/C0452T01.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">07 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Peserta mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[8/5]"
                            @click="openModal('https://i.ibb.co.com/JF2J1jGD/C0444T01.jpg', 'Presentasi karya', 'Peserta mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/JF2J1jGD/C0444T01.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">08 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Peserta mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://i.ibb.co.com/Xr2n7tbS/C0431T01.jpg', 'Karya peserta', 'Menarik perhatian pameran')">
                            <img src="https://i.ibb.co.com/Xr2n7tbS/C0431T01.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">09 • Pameran</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Karya peserta</h3>
                                    <p class="text-gray-300 text-md">Menarik perhatian pameran</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/90"
            @click="closeModal()" style="display: none;">

            <div @click.stop x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
                class="relative w-auto">

                <button @click="closeModal()"
                    class="absolute -top-12 right-0 text-white hover:text-gray-300 transition z-10">
                    <img src="/assets/x.svg" class="w-5" alt="">
                </button>

                <div class="relative shadow-2xl">
                    <img :src="currentImage" :alt="currentTitle" class="w-full h-auto max-h-[70vh] object-contain">

                    <div class="bg-white text-gray-800 px-4 py-3 gap-2 max-w-full">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                            <h3 class="flex md:hidden text-sm font-light italic mb-1">
                                Jumat, 21 Mar 2025
                            </h3>
                            <h3 class="font-jersey text-2xl font-bold">
                                <span x-text="currentTitle"></span>
                            </h3>
                            <h3 class="hidden md:flex text-sm font-light italic">
                                Jumat, 21 Mar 2025
                            </h3>
                        </div>
                        <p class="text-sm text-gray-600">
                            <span x-text="currentDesc"></span>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div @keydown.escape.window="closeModal()"></div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden scroll-mt-24" x-data="{
        showModal: false,
        currentImage: '',
        currentTitle: '',
        currentDesc: '',
        openModal(image, title, desc) {
            this.currentImage = image;
            this.currentTitle = title;
            this.currentDesc = desc;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
        }
    }" id="wdc">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/hum_cat.png" class="absolute w-full h-full object-cover z-0" alt="Human Cat">

        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div>
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ open
                    <span class="text-white">WDC.jpeg</span>
                </h1>

                <div class="mt-10 pb-16">
                    <div class="columns-1 md:columns-2 lg:columns-3 gap-5 space-y-5">

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://i.ibb.co.com/M5VY64Wt/DSC04579.jpg', 'Foto bersama', 'Foto bersama juri dan finalis')">
                            <img src="https://i.ibb.co.com/M5VY64Wt/DSC04579.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">01 • Dokumentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Foto bersama</h3>
                                    <p class="text-gray-300 text-md">Foto bersama juri dan finalis</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[4/3]"
                            @click="openModal('https://i.ibb.co.com/svSQLCzY/DSC04529.jpg', 'Tim Batman Jawa', 'Anggota Tim Batman Jawa')">
                            <img src="https://i.ibb.co.com/svSQLCzY/DSC04529.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">02 • Tim Batman Jawa</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Tim Batman Jawa</h3>
                                    <p class="text-gray-300 text-md">Anggota Tim Batman Jawa</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://i.ibb.co.com/qFpT2DBf/DSC04545.jpg', 'Presentasi karya', 'Finalis mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/qFpT2DBf/DSC04545.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">03 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Finalis mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[4/3]"
                            @click="openModal('https://i.ibb.co.com/zWCL4HW7/DSC04565.jpg', 'Presentasi karya', 'Finalis mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/zWCL4HW7/DSC04565.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">04 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Finalis mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://i.ibb.co.com/V0Qq9wQt/IMG-0284-4-11zon.jpg', 'Presentasi karya', 'Finalis mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/V0Qq9wQt/IMG-0284-4-11zon.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">05 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Finalis mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://i.ibb.co.com/h1LWWwxn/IMG-0285-5-11zon.jpg', 'Tim Awas', 'Anggota Tim Awas')">
                            <img src="https://i.ibb.co.com/h1LWWwxn/IMG-0285-5-11zon.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">06 • Tim Awas</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Tim Awas</h3>
                                    <p class="text-gray-300 text-md">Anggota Tim Awas</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 7 -->
                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://i.ibb.co.com/KpWy1jwK/DSC04506-1-11zon.jpg', 'Finalis WDC', 'Para tim finalis')">
                            <img src="https://i.ibb.co.com/KpWy1jwK/DSC04506-1-11zon.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">07 • Finalis</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Finalis WDC</h3>
                                    <p class="text-gray-300 text-md">Para tim finalis</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://i.ibb.co.com/B2yyXszP/IMG-0387-2-11zon.jpg', 'Presentasi karya', 'Finalis mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/B2yyXszP/IMG-0387-2-11zon.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">08 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Finalis mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>

                        <div class="break-inside-avoid group relative overflow-hidden rounded-lg cursor-pointer aspect-[4/3]"
                            @click="openModal('https://i.ibb.co.com/TDnscPm4/IMG-0371-3-11zon.jpg', 'Presentasi karya', 'Finalis mempresentasikan karya')">
                            <img src="https://i.ibb.co.com/TDnscPm4/IMG-0371-3-11zon.jpg" alt="Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">09 • Presentasi</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">Presentasi karya</h3>
                                    <p class="text-gray-300 text-md">Finalis mempresentasikan karya</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/90"
            @click="closeModal()" style="display: none;">

            <div @click.stop x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
                class="relative w-auto">

                <button @click="closeModal()"
                    class="absolute -top-12 right-0 text-white hover:text-gray-300 transition z-10">
                    <img src="/assets/x.svg" class="w-5" alt="">
                </button>

                <div class="relative shadow-2xl">
                    <img :src="currentImage" :alt="currentTitle" class="w-full h-auto max-h-[70vh] object-contain">

                    <div class="bg-white text-gray-800 px-4 py-3 gap-2 max-w-full">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                            <h3 class="flex md:hidden text-sm font-light italic mb-1">
                                Jumat, 11 Apr 2025
                            </h3>
                            <h3 class="font-jersey text-2xl font-bold">
                                <span x-text="currentTitle"></span>
                            </h3>
                            <h3 class="hidden md:flex text-sm font-light italic">
                                Jumat, 11 Apr 2025
                            </h3>
                        </div>
                        <p class="text-sm text-gray-600">
                            <span x-text="currentDesc"></span>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Keyboard ESC to close -->
        <div @keydown.escape.window="closeModal()"></div>
    </section>

    <section class="w-full bg-[#030841] relative overflow-hidden scroll-mt-24" x-data="{
        showModal: false,
        currentImage: '',
        currentTitle: '',
        currentDesc: '',
        openModal(image, title, desc) {
            this.currentImage = image;
            this.currentTitle = title;
            this.currentDesc = desc;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
        }
    }" id="workshop">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
        <img src="/assets/underground.svg" class="absolute w-full h-full object-cover z-0" alt="Hill">

        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10">
            <div>
                <h1 class="font-jersey text-2xl md:text-3xl text-[#BDBAC6]">$ open
                    <span class="text-white">WORKSHOP.jpeg</span>
                </h1>

                <div class="mt-10 pb-16">
                    <div class="columns-1 md:columns-2 lg:columns-3 gap-5 space-y-5">

                        <div class="col-span-2 row-span-2 group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/5]"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Opening Ceremony"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">01 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 row-span-3 group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Workshop"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">02 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 row-span-3 group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Main Event"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">03 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 row-span-1 group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Competition"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">04 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 md:col-span-6 row-span-2 group relative overflow-hidden rounded-lg cursor-pointer aspect-[8/5]"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Team Building"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">05 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 row-span-2 group relative overflow-hidden rounded-lg cursor-pointer aspect-square"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Awards"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">06 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 row-span-2 group relative overflow-hidden rounded-lg cursor-pointer aspect-[8/5]"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Exhibition"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">07 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-2 row-span-2 group relative overflow-hidden rounded-lg cursor-pointer aspect-[3/4]"
                            @click="openModal('https://placehold.co/1920x1080?text=-', '-', '-')">
                            <img src="https://placehold.co/1080x1080?text=-" alt="Closing"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div
                                    class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                    <span class="text-lg text-[#FFB700] font-jersey mb-1 block">08 • Event</span>
                                    <h3 class="text-white text-2xl font-bold mb-2 font-jersey">-</h3>
                                    <p class="text-gray-300 text-md">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/90"
            @click="closeModal()" style="display: none;">

            <div @click.stop x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
                class="relative w-auto">

                <button @click="closeModal()"
                    class="absolute -top-12 right-0 text-white hover:text-gray-300 transition z-10">
                    <img src="/assets/x.svg" class="w-5" alt="">
                </button>

                <div class="relative shadow-2xl">
                    <img :src="currentImage" :alt="currentTitle" class="w-full h-auto max-h-[70vh] object-contain">

                    <div class="bg-white text-gray-800 px-4 py-3 gap-2 max-w-full">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center">
                            <h3 class="flex md:hidden text-sm font-light italic mb-1">
                                Senin, 01 Jan 2026
                            </h3>
                            <h3 class="font-jersey text-2xl font-bold">
                                <span x-text="currentTitle"></span>
                            </h3>
                            <h3 class="hidden md:flex text-sm font-light italic">
                                Senin, 01 Jan 2026
                            </h3>
                        </div>
                        <p class="text-sm text-gray-600">
                            <span x-text="currentDesc"></span>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Keyboard ESC to close -->
        <div @keydown.escape.window="closeModal()"></div>
    </section>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

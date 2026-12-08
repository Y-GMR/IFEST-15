@extends('layouts.main')

@section('title')
    Merch
@endsection

@section('content')
    @php
        $merchs = App\Models\Merch::all();

        $badges = [
            ['text' => 'POPULER', 'bg' => 'bg-yellow-400', 'textColor' => 'text-yellow-800'],
            ['text' => 'TERBAIK', 'bg' => 'bg-emerald-400', 'textColor' => 'text-emerald-800'],
            ['text' => 'FAVORIT', 'bg' => 'bg-pink-400', 'textColor' => 'text-pink-800'],
            ['text' => 'REKOMENDASI', 'bg' => 'bg-sky-400', 'textColor' => 'text-sky-800'],
        ];
    @endphp

    <div x-data="{
        productModal: false,
        selectedProduct: null,
        openModal(product) {
            this.selectedProduct = product;
            this.productModal = true;
        }
    }">
        <section class="w-full bg-[#030841] relative overflow-hidden">
            <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover z-0" alt="Star">
            <img src="/assets/merch.svg" class="absolute w-full h-full object-cover z-0"" alt="Hill">

            <div class="relative max-w-7xl mx-auto px-6 py-4 z-10 min-h-screen">
                <div class="bg-white w-full h-80 md:h-96 rounded-2xl overflow-hidden shadow-2xl relative mt-5">
                    <img src="/assets/merch_rect.jpg" class="w-full h-full object-cover" alt="Merch">

                    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent">
                        <div class="h-full flex flex-col justify-center px-8 md:px-16 max-w-2xl">
                            <h2 class="font-jersey text-5xl md:text-7xl text-white leading-tight mb-2">
                                IFEST #14
                            </h2>
                            <h3 class="font-jersey text-4xl md:text-6xl text-yellow-400 mb-4">
                                OFFICIAL MERCH
                            </h3>
                            <p class="text-white text-xl md:text-2xl font-light mb-6 font-jersey">
                                Dapatkan merchandise resmi IFEST #14 edisi terbatas!
                            </p>
                            <div class="font-jersey ">
                                <a href="#see-all" id="btnShine"
                                    class="btn-shine relative inline-flex items-center gap-2 bg-gradient-to-r from-[#FFB700] to-[#FFD966] text-slate-800 text-xl
          px-5 py-2 rounded-2xl shadow-lg shadow-yellow-500/30 transform transition-all duration-300 hover:scale-105 hover:shadow-yellow-500/50 active:scale-95">
                                    Lihat semua
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="see-all"
                    class="scroll-mt-28 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 my-12">
                    @forelse($merchs as $index => $merch)
                        @php
                            $badge = $badges[array_rand($badges)];
                        @endphp
                        <a href="#"
                            @click.prevent="openModal({{ json_encode([
                                'id' => $merch->id,
                                'name' => $merch->name,
                                'description' => $merch->description,
                                'price' => $merch->price,
                                'image' => $merch->image,
                                'link' => $merch->link,
                                'bgBadge' => $badge['bg'],
                                'textColorBadge' => $badge['textColor'],
                                'textBadge' => $badge['text'],
                            ]) }})"
                            class="group relative bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">

                            <div class="relative aspect-square bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden">
                                <img src="{{ asset('storage/' . $merch->image) }}"
                                    class="w-full h-full object-contain p-8 transform transition-transform duration-700 group-hover:scale-110 group-hover:rotate-2"
                                    alt="{{ $merch->name }}">


                                <div
                                    class="absolute font-jersey top-2 md:top-4 right-2 md:right-4 {{ $badge['bg'] }} {{ $badge['textColor'] }} px-3 py-1 rounded-full text-xs md:text-sm font-bold shadow-md">
                                    {{ $badge['text'] }}
                                </div>
                            </div>

                            <div class="p-5 bg-white border-yellow-400">
                                <div class="flex items-start justify-between gap-3 md:mb-2">
                                    <h3
                                        class="text-gray-900 text-lg md:text-2xl font-jersey font-bold group-hover:text-[#030841] transition-colors leading-tight">
                                        {{ $merch->name }}
                                    </h3>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xl md:text-3xl font-jersey font-bold text-pink-400">
                                            Rp {{ number_format($merch->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gray-200">
                                <div
                                    class="h-full bg-gradient-to-r from-yellow-400 to-yellow-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left">
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <p class="text-white font-jersey text-2xl">Belum ada produk tersedia</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Product Modal -->
        <div x-show="productModal" x-cloak @click.self="productModal = false" @keydown.escape.window="productModal = false"
            class="fixed inset-0 bg-black/60 z-[9999] flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

            <div @click.stop class="bg-white rounded-xl max-w-5xl w-full max-h-[90vh] overflow-hidden shadow-2xl relative"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">

                <button @click="productModal = false"
                    class="absolute top-4 right-4 z-10 w-8 h-8 border border-[#9195A4] hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="h-4 w-4">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>

                <template x-if="selectedProduct">
                    <div class="grid md:grid-cols-2 gap-0 overflow-y-auto max-h-[90vh]">
                        <div
                            class="bg-gradient-to-br from-gray-50 to-gray-100 p-4 md:p-8 lg:p-12 flex items-center justify-center">
                            <img :src="`/storage/${selectedProduct.image}`" :alt="selectedProduct.name"
                                class="w-full h-auto object-contain max-h-[250px] md:max-h-[400px] lg:max-h-[500px]">
                        </div>

                        <div class="p-8 md:p-12 flex flex-col">
                            <div class="inline-flex items-center gap-2 mb-4">
                                <span
                                    :class="selectedProduct.bgBadge + ' ' + selectedProduct.textColorBadge +
                                        ' px-4 py-1.5 rounded-full text-sm font-bold font-jersey shadow-md'"
                                    x-text="selectedProduct.textBadge">
                                </span>
                            </div>

                            <h2 class="text-3xl md:text-4xl font-jersey font-bold text-gray-900 mb-2"
                                x-text="selectedProduct.name">
                            </h2>

                            <div class="mb-6">
                                <p class="text-4xl md:text-5xl font-jersey font-bold text-pink-400"
                                    x-text="`Rp ${selectedProduct.price.toLocaleString('id-ID')}`">
                                </p>
                            </div>

                            <div class="mb-8 flex-grow">
                                <h3 class="font-jersey text-xl font-bold mb-1 text-gray-900">Deskripsi</h3>
                                <p class="text-gray-600 leading-relaxed" x-text="selectedProduct.description">
                                </p>
                            </div>

                            <div class="space-y-3">
                                <a :href="selectedProduct.link" target="_blank"
                                    class="block w-full bg-[#FFB700] text-slate-800 py-4 rounded-2xl font-jersey text-xl font-bold hover:bg-[#FFB700]/90 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 text-center">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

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

        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection

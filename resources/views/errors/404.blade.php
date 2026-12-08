@extends('layouts.main')

@section('title', '404 Not Found')

@section('content')
    <section class="w-full bg-[#030841] relative overflow-hidden min-h-screen flex items-center justify-center">
        <img src="/assets/bg/bintang.svg" class="absolute inset-0 w-full h-full object-cover opacity-70 z-0" alt="Star">
        <img src="/assets/404.svg" class="absolute w-full h-full object-cover opacity-40 z-0 animate-float" alt="Hill">

        <div class="relative max-w-7xl mx-auto px-6 py-4 z-10 text-center">
            <div class="font-jersey flex flex-col items-center">
                <h1 class="text-white text-[12rem] md:text-[20rem] leading-[1] [filter:drop-shadow(0_0_50px_#E25AB5)]">404
                </h1>
                <span class="text-gray-100 text-xl mt-5">404 Error</span>
                <span class="text-white text-3xl md:text-5xl mt-2">Ups! Ada sesuatu yang salah</span>

                <div class="my-10 flex justify-center">
                    <a href="/" id="btnShine"
                        class="btn-shine relative inline-flex items-center gap-2 bg-gradient-to-r from-[#FFB700] to-[#FFD966] text-slate-800 text-xl
          px-5 py-2 rounded-full shadow-lg shadow-yellow-500/30 transform transition-all duration-300 hover:scale-105 hover:shadow-yellow-500/50 active:scale-95">
                        Kembali ke Home
                    </a>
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
        /* === Button shine border === */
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
            animation: rotate-border 2s linear infinite;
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

        /* === Floating background animation === */
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }
    </style>
@endsection

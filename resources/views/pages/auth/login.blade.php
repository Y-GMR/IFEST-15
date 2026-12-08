@extends('layouts.main')

@section('title')
    Login
@endsection

@section('content')
    <section class="w-full min-h-screen bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/auth.svg" class="w-full h-full object-cover absolute top-0 left-0 z-0" alt="">
        <div class="hidden lg:flex px-32 py-20 relative z-10 gap-36 justify-center items-start w-full">

            <h1 class="text-white text-8xl font-jersey [filter:drop-shadow(0_0_5px_#E25AB5)]">
                Selamat Datang <br> Kembali!
            </h1>

            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8   bg-[#000328] rounded-3xl">
                    <span class="text-white text-4xl font-jersey mb-10 block text-center">
                        Selamat Datang!
                    </span>

                    <form action="{{ route('login') }}" id="desktopForm" method="POST"
                        class="flex flex-col gap-6 font-jersey w-96">
                        @csrf

                        <div class="flex flex-col">
                            <label for="email" class="text-white text-lg mb-2">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email Anda"
                                value="{{ old('email') }}" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('email')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label for="password" class="text-white text-lg mb-2">Password</label>
                            <input type="password" id="password" name="password" placeholder="Masukkan password Anda"
                                required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('password')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <a href="/forgot-password"
                            class="font-jersey text-right text-xl bg-gradient-to-r from-[#5831B7] to-[#D94FB6] bg-clip-text text-transparent">
                            Lupa password?
                        </a>

                        <button id="desktopSubmit" type="submit"
                            class="text-white text-xl p-3 flex items-center justify-center rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] hover:opacity-90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="btn-text">Masuk</span>

                            <svg class="btn-spinner w-6 h-6 hidden  animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>

                    </form>
                    <p class="font-jersey mt-5 text-xl text-white">
                        Belum punya akun?
                        <a href="/register"
                            class="bg-gradient-to-r from-[#5831B7] to-[#D94FB6] bg-clip-text text-transparent">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <div class="lg:hidden mx-auto p-10 relative z-10 ">
            <h1
                class="text-white text-center text-5xl mb-7 font-jersey [filter:drop-shadow(0_0_5px_#E25AB5)] whitespace-nowrap">
                Selamat Datang!
            </h1>
            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8 bg-[#000328] rounded-3xl">
                    <form action="{{ route('login') }}" id="mobileForm" method="POST"
                        class="flex flex-col gap-5 font-jersey w-full">
                        @csrf

                        <div class="flex flex-col">
                            <label for="email" class="text-white text-lg mb-2">Email</label>
                            <input type="email" id="email-mob" name="email" placeholder="Masukkan email Anda"
                                value="{{ old('email') }}" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('email')
                                <p class="text-red-400 text-md mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label for="password" class="text-white text-lg mb-2">Password</label>
                            <input type="password" id="password-mob" name="password" placeholder="Masukkan password Anda"
                                required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('password')
                                <p class="text-red-400 text-md mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <a href="/forgot-password"
                            class="font-jersey text-right text-lg bg-gradient-to-r from-[#5831B7] to-[#D94FB6] bg-clip-text text-transparent">
                            Lupa password?
                        </a>

                        <button id="mobileSubmit"
                            class="flex flex-col text-white  items-center justify-center text-lg p-2 rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] hover:opacity-90 transition">
                            <span class="btn-text">Masuk</span>

                            <svg class="btn-spinner w-6 h-6 hidden  animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </form>
                    <p class="font-jersey mt-5 text-lg text-white">
                        Belum punya akun?
                        <a href="/register"
                            class="bg-gradient-to-r from-[#5831B7] to-[#D94FB6] bg-clip-text text-transparent ">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <script>
        function handleSubmit(formId, buttonId) {
            const form = document.getElementById(formId);
            const button = document.getElementById(buttonId);

            if (!form || !button) return;

            form.addEventListener('submit', () => {
                button.disabled = true;

                const text = button.querySelector('.btn-text');
                const spinner = button.querySelector('.btn-spinner');

                if (text) text.textContent = '';
                if (spinner) spinner.classList.remove('hidden');
            });
        }

        handleSubmit('desktopForm', 'desktopSubmit');

        handleSubmit('mobileForm', 'mobileSubmit');
    </script>
@endsection

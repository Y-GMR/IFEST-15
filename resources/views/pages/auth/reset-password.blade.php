@extends('layouts.main')

@section('title')
    Reset Password
@endsection

@section('content')
    <section class="w-full min-h-screen bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/auth.svg" class="w-full h-full object-cover absolute top-0 left-0 z-0" alt="">
        <div class="hidden lg:flex px-32 py-20 relative z-10 gap-36 justify-center items-start w-full">

            <h1 class="text-white text-8xl font-jersey [filter:drop-shadow(0_0_5px_#E25AB5)]">
                Pulihkan Akun <br> Anda!
            </h1>

            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8   bg-[#000328] rounded-3xl">
                    <span class="text-white text-4xl font-jersey mb-10 block text-center">
                        Pulihkan Akun!
                    </span>

                    <form action="{{ route('password.store') }}" id="desktopForm" method="POST"
                        class="flex flex-col gap-6 font-jersey w-96">
                        @csrf
                        <input type="hidden" name="token" value="{{ request()->route('token') }}">

                        <div class="flex flex-col">
                            <label for="email" class="text-white text-lg mb-2">Email *</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email Anda"
                                value="{{ old('email', request('email')) }}" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('email')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label for="password" class="text-white text-lg mb-2">Password *</label>
                            <input type="password" id="password" name="password" placeholder="Masukkan password baru Anda"
                                required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('password')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-white text-lg mb-2">Konfirmasi Password *</label>
                            <input type="password" name="password_confirmation" placeholder="Konfirmasi password baru Anda"
                                required
                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent text-white focus:outline-none focus:ring-2 focus:ring-white">
                            @error('password_confirmation')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button id="desktopSubmit" type="submit"
                            class="text-white text-xl p-3 flex items-center justify-center rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] hover:opacity-90 transition">
                            <span class="btn-text">Recover</span>

                            <svg class="btn-spinner w-6 h-6 hidden  animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:hidden mx-auto p-10 relative z-10 ">
            <h1
                class="text-white text-center text-5xl mb-7 font-jersey [filter:drop-shadow(0_0_5px_#E25AB5)] whitespace-nowrap">
                Pulihkan Akun!
            </h1>
            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8 bg-[#000328] rounded-3xl">
                    <form action="{{ route('password.store') }}" id="mobileForm" method="POST"
                        class="flex flex-col gap-5 font-jersey w-full">
                        @csrf
                        <input type="hidden" name="token" value="{{ request()->route('token') }}">

                        <div class="flex flex-col">
                            <label for="email" class="text-white text-lg mb-2">Email *</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email Anda"
                                value="{{ old('email', request('email')) }}" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('email')
                                <p class="text-red-400 text-md mt-2">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label for="password" class="text-white text-lg mb-2">Password *</label>
                            <input type="password" id="password" name="password" placeholder="Buat password Anda" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('password')
                                <p class="text-red-400 text-md mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-white text-lg mb-2">Konfirmasi Password *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Konfirmasi password Anda" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('password_confirmation')
                                <p class="text-red-400 text-md mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <button id="mobileSubmit"
                            class="flex flex-col text-white  items-center justify-center text-lg p-2 rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] hover:opacity-90 transition">
                            <span class="btn-text">Recover</span>

                            <svg class="btn-spinner w-6 h-6 hidden  animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </form>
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

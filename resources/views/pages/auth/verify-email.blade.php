@extends('layouts.main')

@section('title')
    Verifikasi Email
@endsection

@section('content')
    <section class="w-full min-h-screen bg-[#030841] relative overflow-hidden">
        <img src="/assets/bg/auth.svg" class="w-full h-full object-cover absolute top-0 left-0 z-0" alt="">
        <div class="hidden lg:flex px-32 py-20 relative z-10 gap-36 justify-center items-start w-full">

            <h1 class="text-white text-8xl font-jersey [filter:drop-shadow(0_0_5px_#E25AB5)]">
                Verifikasi <br> Email Anda!
            </h1>

            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8 bg-[#000328] rounded-3xl">
                    <span class="text-white text-4xl font-jersey mb-10 block text-center">
                        Verifikasi Email!
                    </span>

                    <form action="{{ route('verification.send') }}" id="desktopForm" method="POST"
                        class="flex flex-col gap-6 font-jersey w-96">
                        @csrf
                        <span class="text-white text-xl">Terima kasih telah mendaftar!
                            Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik tautan yang telah kami
                            kirimkan ke email Anda. </span>
                        <span class="text-white text-xl">Jika Anda belum menerima email tersebut, kami dengan senang hati
                            akan
                            mengirimkannya kembali.</span>

                        @if (session('status') == 'verification-link-sent')
                            <span class="text-green-500 text-xl">Tautan verifikasi baru telah dikirim ke alamat email yang
                                Anda
                                gunakan saat pendaftaran.</span>
                        @endif

                        @if ($errors->has('throttle'))
                            <span class="text-red-500 text-xl">{{ $errors->first('throttle') }}</span>
                        @endif

                        <button id="desktopSubmit" type="submit"
                            class="text-white text-xl p-3 flex items-center justify-center rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] hover:opacity-90 transition">
                            <span class="btn-text">Kirim ulang verifikasi</span>

                            <svg class="btn-spinner w-6 h-6 hidden  animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </form>

                    <form action="{{ route('logout') }}" method="POST" class="flex flex-col gap-6 font-jersey w-96 mt-5">
                        @csrf

                        <button type="submit"
                            class="text-white text-xl p-3 flex items-center justify-center rounded-2xl bg-red-600 hover:opacity-90 transition">
                            <span class="btn-text">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:hidden mx-auto p-10 relative z-10 ">
            <h1
                class="text-white text-center text-5xl mb-7 font-jersey [filter:drop-shadow(0_0_5px_#E25AB5)] whitespace-nowrap">
                Verifikasi Email!
            </h1>
            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8 bg-[#000328] rounded-3xl">
                    <form action="{{ route('verification.send') }}" id="mobileForm" method="POST"
                        class="flex flex-col gap-5 font-jersey w-full">
                        @csrf

                        <span class="text-white text-xl">Terima kasih telah mendaftar!
                            Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik tautan yang telah kami
                            kirimkan ke email Anda. </span>
                        <span class="text-white text-xl">Jika Anda belum menerima email tersebut, kami dengan senang hati
                            akan
                            mengirimkannya kembali.</span>

                        @if (session('status') == 'verification-link-sent')
                            <span class="text-green-500 text-xl">Tautan verifikasi baru telah dikirim ke alamat email yang
                                Anda
                                gunakan saat pendaftaran.</span>
                        @endif

                        @if ($errors->has('throttle'))
                            <span class="text-red-500 text-xl">{{ $errors->first('throttle') }}</span>
                        @endif

                        <button id="mobileSubmit"
                            class="disabled:opacity-50 disabled:cursor-not-allowed flex flex-col text-white  items-center justify-center text-lg p-2 rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] hover:opacity-90 transition">
                            <span class="btn-text">Kirim ulang verifikasi</span>

                            <svg class="btn-spinner w-6 h-6 hidden  animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </form>

                    <form action="{{ route('logout') }}" method="POST" class="flex flex-col gap-5 font-jersey w-full mt-5">
                        @csrf

                        <button
                            class="disabled:opacity-50 disabled:cursor-not-allowed flex flex-col text-white items-center justify-center text-lg p-2 rounded-2xl bg-red-600 hover:opacity-90 transition">
                            <span class="btn-text">Keluar</span>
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

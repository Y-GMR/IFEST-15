@extends('layouts.main')

@section('title')
    Register
@endsection

@section('content')
    <section class="w-full min-h-screen bg-[#030841] relative lg:overflow-hidden">

        <img src="/assets/bg/auth.svg"
            class="absolute left-0 w-full
                h-[50%] bottom-0 lg:h-full lg:top-0 object-cover z-0"
            alt="">
        <div class="hidden lg:flex px-32 py-10 relative z-10 gap-36 justify-center items-start w-full">

            <h1 class="text-white text-8xl mt-20 font-jersey
           [filter:drop-shadow(0_0_5px_#E25AB5)]">
                Ayo Lengkapi <br> Data Dirimu!
            </h1>

            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8 bg-[#000328] rounded-3xl">
                    <span class="text-white text-4xl font-jersey mb-10 block text-center">
                        Lengkapi Data Diri Anda!
                    </span>

                    <form action="{{ route('register') }}" id="desktopForm" method="POST"
                        class="flex flex-col gap-6 font-jersey w-96">
                        @csrf

                        <div class="flex flex-col">
                            <label class="text-white text-lg mb-2">Nama Lengkap *</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap Anda" required
                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent text-white focus:outline-none focus:ring-2 focus:ring-white">
                            @error('name')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-white text-lg mb-2">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="Masukkan email Anda" required
                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent text-white focus:outline-none focus:ring-2 focus:ring-white">
                            @error('email')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-white text-lg mb-2">Password *</label>
                            <input type="password" name="password" placeholder="Buat password" required
                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent text-white focus:outline-none focus:ring-2 focus:ring-white">
                            @error('password')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-white text-lg mb-2">Konfirmasi Password *</label>
                            <input type="password" name="password_confirmation" placeholder="Konfirmasi password Anda"
                                required
                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent text-white focus:outline-none focus:ring-2 focus:ring-white">
                            @error('password_confirmation')
                                <p class="text-red-400 text-md mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <label class="flex gap-5 text-white font-jersey text-lg items-center">
                            <input type="checkbox" class="w-8 h-8 accent-purple-600" id="desktopAgree">
                            <span> Dengan mendaftar, Anda menyetujui
                                <span onclick="openTermsModal()" role="button" tabindex="0"
                                    class="cursor-pointer bg-gradient-to-r bg-clip-text text-transparent
           from-[#5831B7] to-[#D94FB6] underline">
                                    Syarat & Ketentuan
                                </span>
                                serta Kebijakan Privasi kami
                            </span>
                        </label>

                        <button type="submit" id="desktopSubmit" disabled
                            class="text-white flex items-center justify-center text-xl p-3 rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="btn-text">Daftar</span>

                            <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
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
                Ayo Lengkapi <br> Data Dirimu!
            </h1>

            <div class="p-0.5 bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B] rounded-3xl">
                <div class="py-10 px-8 bg-[#000328] rounded-3xl">
                    <form action="{{ route('register') }}" id="mobileForm" method="POST"
                        class="flex flex-col gap-5 font-jersey w-full">
                        @csrf

                        <div class="flex flex-col">
                            <label for="email" class="text-white text-lg mb-2">Nama Lengkap *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap Anda" required
                                class="p-3 rounded-2xl border border-[#9195A4] focus:outline-none focus:ring-2 focus:ring-white text-white bg-transparent">
                            @error('name')
                                <p class="text-red-400 text-md mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label for="email" class="text-white text-lg mb-2">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="Masukkan email Anda" required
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

                        <label class="flex gap-5 text-white font-jersey text-base items-center">
                            <input type="checkbox" id="mobileAgree" class="w-6 h-6 accent-purple-600">
                            <span> Dengan mendaftar, Anda menyetujui
                                <span onclick="openTermsModal()" role="button" tabindex="0"
                                    class="cursor-pointer bg-gradient-to-r bg-clip-text text-transparent
           from-[#5831B7] to-[#D94FB6] underline">
                                    Syarat & Ketentuan
                                </span> serta Kebijakan Privasi kami
                            </span>
                        </label>
                        <button type="submit" id="mobileSubmit" disabled
                            class="text-white text-xl p-3 flex items-center justify-center rounded-2xl bg-gradient-to-r from-[#5831B7] to-[#D34EB6] disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="btn-text">Daftar</span>

                            <svg class="btn-spinner hidden w-6 h-6 animate-spin text-white"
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

        <div id="termsModal" class="fixed  inset-0 p-5 bg-black/70 hidden z-50 flex items-center justify-center">
            <div class="p-0.5 rounded-xl max-w-lg bg-gradient-to-tr from-[#5831B7] to-[#DA4F5B]">

                <div class="bg-[#000328] rounded-xl text-center max-h-[80vh] p-6 relative
         ">
                    <div class="flex items-center justify-center mb-10">

                        <img src="assets/luigi.svg" class="w-32" alt="">
                    </div>

                    <button onclick="closeTermsModal()"
                        class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4] hover:border-white rounded-lg flex items-center justify-center transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="h-4 w-4">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>

                    <h2 class="text-white text-3xl font-jersey mb-4 text-center">
                        Syarat & Ketentuan
                    </h2>

                    <div class="text-white text-base lg:text-lg font-jersey">
                        <p>Dengan mengisi formulir ini, saya menyetujui penggunaan data pribadi saya oleh panitia IFEST #15
                            untuk keperluan komunikasi dan informasi terkait acara, serta menjamin bahwa data tersebut akan
                            dijaga kerahasiaannya dan tidak disebarkan tanpa izin.</p>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <script>
        const desktopCheckbox = document.getElementById('desktopAgree');
        const desktopBtn = document.getElementById('desktopSubmit');
        if (desktopCheckbox && desktopBtn) {
            desktopCheckbox.addEventListener('change', () => {
                desktopBtn.disabled = !desktopCheckbox.checked;
            });
        }

        const mobileCheckbox = document.getElementById('mobileAgree');
        const mobileBtn = document.getElementById('mobileSubmit');
        if (mobileCheckbox && mobileBtn) {
            mobileCheckbox.addEventListener('change', () => {
                mobileBtn.disabled = !mobileCheckbox.checked;
            });
        }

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

        function openTermsModal() {
            document.getElementById('termsModal').classList.remove('hidden');
        }

        function closeTermsModal() {
            document.getElementById('termsModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('termsModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeTermsModal();
            }
        });
    </script>
@endsection

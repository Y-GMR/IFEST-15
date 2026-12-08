@extends('layouts.main')

@section('title')
    Akun
@endsection

@section('content')
    @if (Auth::user()->role == 2)
        @include('partials.nav-admin')
    @else
        @include('partials.nav-participant')
    @endif
    <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
        <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Akun</h1>
        <div class="flex flex-col gap-5">
            <div class="flex-1 flex flex-col gap-4">
                <form action="{{ route('akun.update') }}" method="POST" id="updateProfilForm">
                    @method('PATCH')
                    @csrf
                    <div class="bg-white
                    shadow rounded-lg p-6">
                        <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                            Informasi Pribadi
                            <span class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                        </h3>
                        <div class="flex flex-col gap-4">
                            <div class="flex flex-col font-jersey">
                                <label class="text-lg mb-2">Nama Lengkap *</label>
                                <input type="text" name="name" required placeholder="Masukkan nama lengkap Anda"
                                    value="{{ Auth::user()->name }}"
                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                            </div>
                            <div class="flex flex-col font-jersey">
                                <label class="text-lg mb-2">Email</label>
                                <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                    {{ Auth::user()->email }}
                                </div>
                            </div>
                            <button id="submitProfile" type="submit"
                                class="disabled:opacity-50 disabled:cursor-not-allowed text-white mt-2 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-green-600 hover:opacity-90 transition ">
                                <span class="btn-text">Simpan</span>

                                <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="flex-1 flex flex-col gap-4">
                <form action="{{ route('akun.change_pass') }}" method="POST" id="resetPassForm">
                    @method('PATCH')
                    @csrf
                    <div class="bg-white
                    shadow rounded-lg p-6">
                        <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                            Ubah Password
                            <span class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                        </h3>
                        <div class="flex flex-col gap-4">
                            <div class="flex flex-col font-jersey">
                                <label class="text-lg mb-2">Password saat ini *</label>
                                <input type="password" name="current_pass" required placeholder="Masukkan password saat ini"
                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                @error('current_pass')
                                    <p class="text-red-400 text-md mt-1 font-jersey">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col font-jersey">
                                <label class="text-lg mb-2">Password baru *</label>
                                <input type="password" name="new_pass" required placeholder="Masukkan password baru"
                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                @error('new_pass')
                                    <p class="text-red-400 text-md mt-1 font-jersey">{{ $message }}</p>
                                @enderror
                                @error('confirm_new_pass')
                                    <p class="text-red-400 text-md mt-1 font-jersey">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col font-jersey">
                                <label class="text-lg mb-2">Konfirmasi Password baru *</label>
                                <input type="password" name="confirm_new_pass" required
                                    placeholder="Konfirmasi password baru"
                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                            </div>
                            <button id="submitReset" type="submit"
                                class="disabled:opacity-50 disabled:cursor-not-allowed text-white mt-2 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-green-600 hover:opacity-90 transition ">
                                <span class="btn-text">Simpan</span>

                                <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                @csrf
                <button id="logoutBtn" type="submit"
                    class="w-full disabled:opacity-50 disabled:cursor-not-allowed text-white mt-5 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-red-600 hover:opacity-90 transition ">
                    <span class="btn-text">Logout</span>

                    <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                        </path>
                    </svg>
                </button>
            </form>
        </div>
    </section>

    @if ($errors->has('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('error') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('name'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('name') }}", 'error');
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif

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

        handleSubmit('updateProfilForm', 'submitProfile');
        handleSubmit('resetPassForm', 'submitReset');
        handleSubmit('logoutForm', 'logoutBtn');

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');

            toast.className = `
        fixed bottom-0 right-0 z-50 m-5 px-5 py-3 rounded-xl shadow-lg
        text-white font-jersey text-md lg:text-lg
        opacity-0 transition-opacity duration-500 ease-in-out
        ${type === 'error' ? 'bg-red-600' : 'bg-green-600'}
    `;

            toast.innerText = message;
            document.body.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.add('opacity-100');
            });

            setTimeout(() => {
                toast.classList.remove('opacity-100');
                toast.classList.add('opacity-0');

                setTimeout(() => {
                    toast.remove();
                }, 500);
            }, 3500);
        }
    </script>
@endsection

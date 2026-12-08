@extends('layouts.main')

@section('title', 'Edit Workshop')

@section('content')
    @include('partials.nav-admin')

    <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
        <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Edit Information</h1>

        @if ($workshop)
            <button id="toggle"
                class="w-full flex items-center justify-between font-jersey text-3xl bg-gray-100 p-3 rounded-lg text-[#1B211A]">
                <span>Workshop</span>
                <svg id="arrow" class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="content" class=" transition-all duration-300 mt-6 mb-10 text-[#1B211A]">
                <div class="flex flex-col-reverse lg:flex-row gap-6">
                    <div class="flex-1 flex flex-col gap-4">
                        <form action="{{ route('admin.workshop.updatePersonal', $workshop->id) }}" method="POST"
                            id="informasi_workshop">
                            @method('PATCH')
                            @csrf
                            <div class="bg-white shadow rounded-lg p-6">
                                <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                    Informasi Pribadi
                                    <span
                                        class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                </h3>
                                <div class="flex flex-col gap-4">
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Nama Lengkap</label>
                                        <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                            {{ $workshop->user->name }}
                                        </div>
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Institusi *</label>
                                        <input type="text" name="institution" required
                                            placeholder="Masukkan institusi pendidikan Anda"
                                            value="{{ $workshop->institution }}"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Nomor Telepon *</label>
                                        <input type="tel" name="phone" required
                                            placeholder="Masukkan nomor telepon Anda" value="{{ $workshop->phone }}"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Gender *</label>
                                        <div class="flex gap-6 items-center h-8">
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="gender" value="pria"
                                                    class="accent-black w-5 h-5"
                                                    {{ isset($workshop) && $workshop->gender === 'pria' ? 'checked' : '' }}>
                                                <span>Pria</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="gender" value="perempuan"
                                                    class="accent-black w-5 h-5"
                                                    {{ isset($workshop) && $workshop->gender === 'perempuan' ? 'checked' : '' }}>
                                                <span>Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Tanggal Lahir *</label>
                                        <input type="date" name="birth_date" value="{{ $workshop->birth_date }}" required
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>
                                    <button id="submitWorkshop" type="submit"
                                        class="disabled:opacity-50 disabled:cursor-not-allowed text-white mt-2 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-green-600 hover:opacity-90 transition ">
                                        <span class="btn-text">Simpan</span>

                                        <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="flex-1">
                        <div class="bg-white shadow rounded-lg p-6">

                            <div class="flex justify-between items-start">
                                <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                    Berkas Pendaftaran
                                    <span
                                        class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                </h3>
                                <button x-data="{ open: true }" @mouseenter="open = true" @mouseleave="open = false"
                                    @click="open = !open" @click.outside="open = false" type="button"
                                    class="relative mt-1 font-jersey button border-l-8 border px-4 rounded-lg flex items-center gap-2
                                        @if ($workshop->status === 'pending') border-orange-500 bg-orange-100 text-orange-800
                                        @elseif($workshop->status === 'verified') border-green-500 bg-green-100 text-green-800
                                        @elseif($workshop->status === 'revision') border-red-500 bg-red-100 text-red-800
                                        @else border-gray-500 bg-gray-100 text-gray-800 @endif">

                                    <span>{{ ucfirst($workshop->status) }}</span>

                                    <span
                                        class="flex items-center justify-center w-4 h-4 rounded-full border border-current text-current text-xs font-bold">
                                        i
                                    </span>

                                    @if ($workshop->status_note)
                                        <span x-show="open" x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                            x-transition:leave="transition ease-in duration-150"
                                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                            class="flex flex-col gap-2 absolute bottom-full right-0 mb-2
                                            inline-block w-64 max-w-[calc(100vw-2rem)]
                                            break-words  rounded-lg text-[#1B211A] text-sm border text-balance
                                            p-3 shadow-lg z-20
                                            @if ($workshop->status === 'pending') border-orange-500 bg-orange-100
                                            @elseif($workshop->status === 'verified') border-green-500 bg-green-100
                                            @elseif($workshop->status === 'revision') border-red-500 bg-red-100
                                            @else border-gray-500 bg-gray-100 @endif">
                                            <span>Catatan Admin</span>
                                            <span>
                                                <hr
                                                    class="@if ($workshop->status === 'pending') border-orange-500
                                            @elseif($workshop->status === 'verified') border-green-500
                                            @elseif($workshop->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                            </span>

                                            {{ $workshop->status_note }}
                                            <hr
                                                class="@if ($workshop->status === 'pending') border-orange-500
                                            @elseif($workshop->status === 'verified') border-green-500
                                            @elseif($workshop->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                            <span>CP: 085342420678 (Riandy)</span>
                                        </span>
                                    @endif

                                </button>
                            </div>
                            <div class="flex flex-col gap-4">
                                <form action="{{ route('admin.workshop.upload.ktm', $workshop->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="flex flex-col font-jersey justify-center">
                                        <div class="mb-2 flex items-center justify-between gap-2">
                                            <label class="text-lg">Kartu Tanda Mahasiswa *</label>
                                        </div>

                                        <div class="flex w-full">
                                            <input type="file" name="file" accept=".pdf" required
                                                class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                            @if ($workshop->ktm)
                                                <a href="{{ url('/files/' . basename($workshop->ktm)) }}" target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-green-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Simpan
                                                </button>
                                            @endif


                                        </div>
                                    </div>
                                </form>
                                <form action="{{ route('admin.workshop.upload.payment', $workshop->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="flex flex-col font-jersey justify-center">
                                        <div class="mb-2 flex items-center justify-between gap-2">
                                            <label class="text-lg">Bukti Pembayaran *</label>
                                        </div>

                                        <div class="flex w-full">
                                            <input type="file" name="file" accept=".pdf" required
                                                class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                            @if ($workshop->payment)
                                                <a href="{{ url('/files/' . basename($workshop->payment)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-green-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Simpan
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </form>
                                <form action="{{ route('admin.workshop.upload.twibbon', $workshop->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="flex flex-col font-jersey justify-center">
                                        <div class="mb-2 flex items-center justify-between gap-2">
                                            <label class="text-lg">Bukti Upload Twibbon *</label>
                                        </div>

                                        <div class="flex w-full">
                                            <input type="file" name="file" accept=".pdf" required
                                                class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                            @if ($workshop->twibbon)
                                                <a href="{{ url('/files/' . basename($workshop->twibbon)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-green-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Simpan
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </form>
                                <form action="{{ route('admin.workshop.upload.follow_story', $workshop->id) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="flex flex-col font-jersey justify-center">
                                        <div class="mb-2 flex items-center justify-between gap-2">
                                            <label class="text-lg">Bukti Follow & Upload Story *</label>
                                        </div>

                                        <div class="flex w-full">
                                            <input type="file" name="file" accept=".pdf" required
                                                class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                            @if ($workshop->follow_story)
                                                <a href="{{ url('/files/' . basename($workshop->follow_story)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="px-5 text-lg text-white bg-green-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Simpan
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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

                handleSubmit('informasi_workshop', 'submitWorkshop');

                document.addEventListener('DOMContentLoaded', () => {
                    const container = document.querySelector('#content > div');
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            </script>
        @endif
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

    @if ($errors->has('institution'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('institution') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('competition'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('competition') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('address'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('address') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('phone'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('phone') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('gender'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('gender') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('birth_date'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('birth_date') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('team_id'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('team_id') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('member_id'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('member_id') }}", 'error');
            });
        </script>
    @endif

    @error('file')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $message }}", 'error');
            });
        </script>
    @enderror

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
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

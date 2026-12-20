@extends('layouts.main')

@section('title', 'Edit Team')

@section('content')
    @include('partials.nav-admin')
    @if ($team->competition === 'wdc')
        <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
            <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Edit Information</h1>
            @if ($team)
                <button id="wdcToggle"
                    class="w-full flex items-center justify-between font-jersey text-3xl bg-gray-100 p-3 rounded-lg text-[#1B211A] mt-5">
                    <span>WDC</span>
                    <svg id="wdcArrow" class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="wdcContent" class=" transition-all duration-300 mt-6 mb-10 text-[#1B211A]">
                    <div class="flex flex-col-reverse lg:flex-row gap-6">
                        <div class="flex-1 flex flex-col gap-5">
                            @foreach ($team->members as $index => $member)
                                <div class="bg-white shadow rounded-lg p-6 flex flex-col gap-2">
                                    @if ($index == 0)
                                        <h3 class="font-jersey text-2xl mb-6 relative inline-flex">
                                            <span class="relative">
                                                Ketua
                                                <span
                                                    class="absolute left-0 bottom-[-5px] h-[3px] w-1/2 rounded-lg bg-[#1B211A]"></span>
                                            </span>
                                        </h3>
                                    @else
                                        <div class="flex justify-between items-start">
                                            <h3 class="font-jersey text-2xl mb-6 relative inline-flex">
                                                <span class="relative">
                                                    Anggota {{ $index }}
                                                    <span
                                                        class="absolute left-0 bottom-[-5px] h-[3px] w-1/2 rounded-lg bg-[#1B211A]"></span>
                                                </span>
                                            </h3>
                                            <form action="{{ route('admin.team.edit.destroyMember') }}" method="POST">
                                                @method('DELETE')
                                                @csrf
                                                <input type="hidden" name="member_id" value="{{ $member->id }}">

                                                <button
                                                    class="disabled:opacity-50 disabled:cursor-not-allowed font-jersey button border-red-500  bg-red-100 text-red-800 border border-l-8 px-4 rounded-lg">
                                                    Hapus dari Tim
                                                </button>
                                            </form>

                                        </div>
                                    @endif

                                    <form id="updateMemberForm_wdc{{ $member->id }}"
                                        action="{{ route('admin.team.edit.updateMember') }}" method="POST">
                                        @method('PATCH')
                                        @csrf
                                        <input type="hidden" name="member_id" value="{{ $member->id }}">

                                        <div class="flex flex-col gap-4">
                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Lengkap *</label>
                                                <input type="text" name="name" value="{{ $member->name }}" required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                           focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nomor Telepon *</label>
                                                <input type="text" name="phone" value="{{ $member->phone }}" required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Gender *</label>
                                                <div class="flex gap-6 items-center h-8">
                                                    <label class="flex items-center gap-2 cursor-pointer">
                                                        <input type="radio" name="gender" value="pria"
                                                            class="accent-black w-5 h-5"
                                                            {{ isset($member) && $member->gender === 'pria' ? 'checked' : '' }}>
                                                        <span>Pria</span>
                                                    </label>
                                                    <label class="flex items-center gap-2 cursor-pointer">
                                                        <input type="radio" name="gender" value="perempuan"
                                                            class="accent-black w-5 h-5"
                                                            {{ isset($member) && $member->gender === 'perempuan' ? 'checked' : '' }}>
                                                        <span>Perempuan</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Tanggal Lahir *</label>
                                                <input type="date" name="birth_date" value="{{ $member->birth_date }}"
                                                    required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <button id="updateMemberWdc_{{ $member->id }}" type="submit"
                                                class="disabled:opacity-50 disabled:cursor-not-allowed
                                                text-white mt-2 font-jersey text-xl p-3
                                                rounded-2xl bg-green-600 hover:opacity-90 transition flex items-center justify-center">
                                                <span class="btn-text">Simpan</span>
                                                <svg class="btn-spinner w-6 h-6 animate-spin hidden text-white"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                            @if ($team->members->count() < 3)
                                <div x-data="{ openAddMember: false }">
                                    <button type="button" @click="openAddMember = true"
                                        class="w-full disabled:opacity-50 disabled:cursor-not-allowed
               text-white mt-2 font-jersey text-xl p-3
               rounded-2xl bg-blue-600 hover:opacity-90 transition">
                                        Tambah anggota [{{ $team->members->count() }}/3]
                                    </button>

                                    <div x-show="openAddMember" x-cloak
                                        class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                                        <div @click.away="openAddMember = false"
                                            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8 relative">

                                            <button @click="openAddMember = false"
                                                class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                   hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">
                                                ✕
                                            </button>

                                            <h2 class="text-2xl font-jersey mb-6 text-center">
                                                Tambah Anggota
                                            </h2>

                                            <form id="addMemberForm_wdc" method="POST"
                                                action="{{ route('admin.team.edit.addMember') }}"
                                                class="flex flex-col gap-4">
                                                @csrf
                                                <input type="hidden" name="team_id" value="{{ $team->id }}">

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Nama Lengkap *</label>
                                                    <input type="text" name="name" required
                                                        placeholder="Masukkan nama anggota"
                                                        class="p-3 rounded-2xl border border-[#9195A4]
                           focus:outline-none focus:ring-2 focus:ring-black">
                                                </div>

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Nomor Telepon *</label>
                                                    <input type="text" name="phone" required
                                                        placeholder="Masukkan nomor telepon"
                                                        class="p-3 rounded-2xl border border-[#9195A4]
                           focus:outline-none focus:ring-2 focus:ring-black">
                                                </div>

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Gender *</label>
                                                    <div class="flex gap-6 items-center h-full">
                                                        <label class="flex items-center gap-2 cursor-pointer">
                                                            <input type="radio" name="gender" value="pria" required
                                                                class="accent-black w-5 h-5">
                                                            <span>Pria</span>
                                                        </label>
                                                        <label class="flex items-center gap-2 cursor-pointer">
                                                            <input type="radio" name="gender" value="perempuan"
                                                                required class="accent-black w-5 h-5">
                                                            <span>Perempuan</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Tanggal Lahir *</label>
                                                    <input type="date" name="birth_date" required
                                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                                </div>

                                                <button id="submitMemberWdc" type="submit"
                                                    class="disabled:opacity-50 disabled:cursor-not-allowed mt-4 text-white font-jersey text-xl p-3
                       rounded-2xl bg-blue-600 hover:opacity-90 transition flex items-center justify-center">
                                                    <span class="btn-text">Tambah</span>
                                                    <svg class="btn-spinner w-6 h-6 animate-spin hidden text-white"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="bg-white shadow rounded-lg p-6">
                                <div class="flex justify-between items-start">
                                    <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                        Informasi Tim
                                        <span
                                            class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                    </h3>
                                    <button x-data="{ open: true }" @mouseenter="open = true" @mouseleave="open = false"
                                        @click="open = !open" @click.outside="open = false" type="button"
                                        class="relative mt-1 font-jersey button border-l-8 border px-4 rounded-lg flex items-center gap-2
                                        @if ($team->status === 'pending') border-orange-500 bg-orange-100 text-orange-800
                                        @elseif($team->status === 'verified') border-green-500 bg-green-100 text-green-800
                                        @elseif($team->status === 'revision') border-red-500 bg-red-100 text-red-800
                                        @else border-gray-500 bg-gray-100 text-gray-800 @endif">

                                        <span>{{ ucfirst($team->status) }}</span>

                                        <span
                                            class="flex items-center justify-center w-4 h-4 rounded-full border border-current text-current text-xs font-bold">
                                            i
                                        </span>

                                        @if ($team->status_note)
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
                                            @if ($team->status === 'pending') border-orange-500 bg-orange-100
                                            @elseif($team->status === 'verified') border-green-500 bg-green-100
                                            @elseif($team->status === 'revision') border-red-500 bg-red-100
                                            @else border-gray-500 bg-gray-100 @endif">
                                                <span>Catatan Admin</span>
                                                <span>
                                                    <hr
                                                        class="@if ($team->status === 'pending') border-orange-500
                                            @elseif($team->status === 'verified') border-green-500
                                            @elseif($team->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                                </span>

                                                {{ $team->status_note }}
                                                <hr
                                                    class="@if ($team->status === 'pending') border-orange-500
                                            @elseif($team->status === 'verified') border-green-500
                                            @elseif($team->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                                <span>CP: 081231162826 (Cindy)</span>
                                            </span>
                                        @endif
                                    </button>
                                </div>
                                <div class="flex flex-col gap-4 mb-10">
                                    <form action="{{ route('admin.team.edit.updateTeam', $team->id) }}" method="POST"
                                        id="informasi_wdc">
                                        @method('PATCH')
                                        @csrf
                                        <div class="flex flex-col gap-4">
                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Tim</label>
                                                <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                                    {{ $team->name }}
                                                </div>
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Institusi *</label>
                                                <input type="text" name="institution" required
                                                    placeholder="Masukkan institusi pendidikan Anda"
                                                    value="{{ $team->institution }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Alamat Institusi *</label>
                                                <input type="text" name="address" required
                                                    placeholder="Masukkan alamat institusi pendidikan Anda"
                                                    value="{{ $team->address }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2 text-red-500">Link Proyek [Repo GitHub Publik]
                                                    *</label>
                                                <input type="url" name="link_proj"
                                                    placeholder="Masukkan link repository GitHub Anda"
                                                    value="{{ $team->link_proj }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>
                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2 text-red-500">Link Deploy Website *</label>
                                                <input type="url" name="link_deploy"
                                                    placeholder="Masukkan link deploy hasil website Anda"
                                                    value="{{ $team->link_deploy }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>
                                            <button id="submitWdc" type="submit"
                                                class="disabled:opacity-50 disabled:cursor-not-allowed text-white mt-2 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-green-600 hover:opacity-90 transition ">
                                                <span class="btn-text">Simpan</span>

                                                <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="flex justify-between items-start">
                                    <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                        Berkas Pendaftaran
                                        <span
                                            class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                    </h3>
                                </div>
                                <div class="flex flex-col gap-4">
                                    <form action="{{ route('admin.wdc.upload.ktm', $team->id) }}" method="POST"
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
                                                @if ($team->ktm)
                                                    <a href="{{ url('/files/' . basename($team->ktm)) }}" target="_blank"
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
                                    <form action="{{ route('admin.wdc.upload.payment', $team->id) }}" method="POST"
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
                                                @if ($team->payment)
                                                    <a href="{{ url('/files/' . basename($team->payment)) }}"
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
                                    <form action="{{ route('admin.wdc.upload.approval_letter', $team->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="flex flex-col font-jersey justify-center">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <label class="text-lg">Surat Persetujuan Institusi *</label>
                                            </div>

                                            <div class="flex w-full">
                                                <input type="file" name="file" accept=".pdf" required
                                                    class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                                @if ($team->approval_letter)
                                                    <a href="{{ url('/files/' . basename($team->approval_letter)) }}"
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
                                    <form action="{{ route('admin.wdc.upload.follow_story_twibbon', $team->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="flex flex-col font-jersey justify-center">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <label class="text-lg">Bukti Follow, Upload Story & Twibbon *</label>
                                            </div>

                                            <div class="flex w-full">
                                                <input type="file" name="file" accept=".pdf" required
                                                    class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                                @if ($team->follow_story_twibbon)
                                                    <a href="{{ url('/files/' . basename($team->follow_story_twibbon)) }}"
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

                    handleSubmit('informasi_wdc', 'submitWdc');
                    handleSubmit('addMemberForm_wdc', 'submitMemberWdc');

                    document.querySelectorAll('form[id^="updateMemberForm_wdc"]').forEach(form => {
                        const memberId = form.id.replace('updateMemberForm_wdc', '');
                        handleSubmit(form.id, 'updateMemberWdc_' + memberId);
                    });

                    document.addEventListener('DOMContentLoaded', () => {
                        const container = document.querySelector('#content > div');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    });

                    const wdcToggle = document.getElementById('wdcToggle');
                    const wdcContent = document.getElementById('wdcContent');
                    const wdcArrow = document.getElementById('wdcArrow');

                    wdcToggle.addEventListener('click', () => {
                        wdcContent.classList.toggle('hidden');
                        wdcArrow.classList.toggle('rotate-180');
                    });
                </script>
            @endif

        </section>
    @endif

    @if ($team->competition === 'ctf')
        <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
            <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Edit Information</h1>
            @if ($team)
                <button id="ctfToggle"
                    class="w-full flex items-center justify-between font-jersey text-3xl bg-gray-100 p-3 rounded-lg text-[#1B211A] mt-5">
                    <span>CTF</span>
                    <svg id="ctfArrow" class="w-6 h-6 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="ctfContent" class=" transition-all duration-300 mt-6 mb-10 text-[#1B211A]">
                    <div class="flex flex-col-reverse lg:flex-row gap-6">
                        <div class="flex-1 flex flex-col gap-5">
                            @foreach ($team->members as $index => $member)
                                <div class="bg-white shadow rounded-lg p-6 flex flex-col gap-2">
                                    @if ($index == 0)
                                        <h3 class="font-jersey text-2xl mb-6 relative inline-flex">
                                            <span class="relative">
                                                Ketua
                                                <span
                                                    class="absolute left-0 bottom-[-5px] h-[3px] w-1/2 rounded-lg bg-[#1B211A]"></span>
                                            </span>
                                        </h3>
                                    @else
                                        <div class="flex justify-between items-start">
                                            <h3 class="font-jersey text-2xl mb-6 relative inline-flex">
                                                <span class="relative">
                                                    Anggota {{ $index }}
                                                    <span
                                                        class="absolute left-0 bottom-[-5px] h-[3px] w-1/2 rounded-lg bg-[#1B211A]"></span>
                                                </span>
                                            </h3>
                                            <form action="{{ route('admin.team.edit.destroyMember') }}" method="POST">
                                                @method('DELETE')
                                                @csrf
                                                <input type="hidden" name="member_id" value="{{ $member->id }}">

                                                <button
                                                    class="disabled:opacity-50 disabled:cursor-not-allowed font-jersey button border-red-500  bg-red-100 text-red-800 border border-l-8 px-4 rounded-lg">
                                                    Hapus dari Tim
                                                </button>
                                            </form>

                                        </div>
                                    @endif

                                    <form id="updateMemberForm_ctf{{ $member->id }}"
                                        action="{{ route('admin.team.edit.updateMember') }}" method="POST">
                                        @method('PATCH')
                                        @csrf
                                        <input type="hidden" name="member_id" value="{{ $member->id }}">

                                        <div class="flex flex-col gap-4">
                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Lengkap *</label>
                                                <input type="text" name="name" value="{{ $member->name }}"
                                                    required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                           focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nomor Telepon *</label>
                                                <input type="text" name="phone" value="{{ $member->phone }}"
                                                    required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Gender *</label>
                                                <div class="flex gap-6 items-center h-8">
                                                    <label class="flex items-center gap-2 cursor-pointer">
                                                        <input type="radio" name="gender" value="pria"
                                                            class="accent-black w-5 h-5"
                                                            {{ isset($member) && $member->gender === 'pria' ? 'checked' : '' }}>
                                                        <span>Pria</span>
                                                    </label>
                                                    <label class="flex items-center gap-2 cursor-pointer">
                                                        <input type="radio" name="gender" value="perempuan"
                                                            class="accent-black w-5 h-5"
                                                            {{ isset($member) && $member->gender === 'perempuan' ? 'checked' : '' }}>
                                                        <span>Perempuan</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Tanggal Lahir *</label>
                                                <input type="date" name="birth_date"
                                                    value="{{ $member->birth_date }}" required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <button id="updateMemberCtf_{{ $member->id }}" type="submit"
                                                class="disabled:opacity-50 disabled:cursor-not-allowed
                                                text-white mt-2 font-jersey text-xl p-3
                                                rounded-2xl bg-green-600 hover:opacity-90 transition flex items-center justify-center">
                                                <span class="btn-text">Simpan</span>
                                                <svg class="btn-spinner w-6 h-6 animate-spin hidden text-white"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                            @if ($team->members->count() < 2)
                                <div x-data="{ openAddMember: false }">
                                    <button type="button" @click="openAddMember = true"
                                        class="w-full disabled:opacity-50 disabled:cursor-not-allowed
               text-white mt-2 font-jersey text-xl p-3
               rounded-2xl bg-blue-600 hover:opacity-90 transition">
                                        Tambah anggota [{{ $team->members->count() }}/2]
                                    </button>

                                    <div x-show="openAddMember" x-cloak
                                        class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                                        <div @click.away="openAddMember = false"
                                            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8 relative">

                                            <button @click="openAddMember = false"
                                                class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                   hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">
                                                ✕
                                            </button>

                                            <h2 class="text-2xl font-jersey mb-6 text-center">
                                                Tambah Anggota
                                            </h2>

                                            <form id="addMemberForm_ctf" method="POST"
                                                action="{{ route('admin.team.edit.addMember') }}"
                                                class="flex flex-col gap-4">
                                                @csrf
                                                <input type="hidden" name="team_id" value="{{ $team->id }}">

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Nama Lengkap *</label>
                                                    <input type="text" name="name" required
                                                        placeholder="Masukkan nama anggota"
                                                        class="p-3 rounded-2xl border border-[#9195A4]
                           focus:outline-none focus:ring-2 focus:ring-black">
                                                </div>

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Nomor Telepon *</label>
                                                    <input type="text" name="phone" required
                                                        placeholder="Masukkan nomor telepon"
                                                        class="p-3 rounded-2xl border border-[#9195A4]
                           focus:outline-none focus:ring-2 focus:ring-black">
                                                </div>

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Gender *</label>
                                                    <div class="flex gap-6 items-center h-full">
                                                        <label class="flex items-center gap-2 cursor-pointer">
                                                            <input type="radio" name="gender" value="pria" required
                                                                class="accent-black w-5 h-5">
                                                            <span>Pria</span>
                                                        </label>
                                                        <label class="flex items-center gap-2 cursor-pointer">
                                                            <input type="radio" name="gender" value="perempuan"
                                                                required class="accent-black w-5 h-5">
                                                            <span>Perempuan</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="flex flex-col font-jersey">
                                                    <label class="text-lg mb-2">Tanggal Lahir *</label>
                                                    <input type="date" name="birth_date" required
                                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                                </div>

                                                <button id="submitMemberCtf" type="submit"
                                                    class="disabled:opacity-50 disabled:cursor-not-allowed mt-4 text-white font-jersey text-xl p-3
                       rounded-2xl bg-blue-600 hover:opacity-90 transition flex items-center justify-center">
                                                    <span class="btn-text">Tambah</span>
                                                    <svg class="btn-spinner w-6 h-6 animate-spin hidden text-white"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor"
                                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="bg-white shadow rounded-lg p-6">
                                <div class="flex justify-between items-start">
                                    <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                        Informasi Tim
                                        <span
                                            class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                    </h3>
                                    <button x-data="{ open: true }" @mouseenter="open = true" @mouseleave="open = false"
                                        @click="open = !open" @click.outside="open = false" type="button"
                                        class="relative mt-1 font-jersey button border-l-8 border px-4 rounded-lg flex items-center gap-2
                                        @if ($team->status === 'pending') border-orange-500 bg-orange-100 text-orange-800
                                        @elseif($team->status === 'verified') border-green-500 bg-green-100 text-green-800
                                        @elseif($team->status === 'revision') border-red-500 bg-red-100 text-red-800
                                        @else border-gray-500 bg-gray-100 text-gray-800 @endif">

                                        <span>{{ ucfirst($team->status) }}</span>

                                        <span
                                            class="flex items-center justify-center w-4 h-4 rounded-full border border-current text-current text-xs font-bold">
                                            i
                                        </span>

                                        @if ($team->status_note)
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
                                            @if ($team->status === 'pending') border-orange-500 bg-orange-100
                                            @elseif($team->status === 'verified') border-green-500 bg-green-100
                                            @elseif($team->status === 'revision') border-red-500 bg-red-100
                                            @else border-gray-500 bg-gray-100 @endif">
                                                <span>Catatan Admin</span>
                                                <span>
                                                    <hr
                                                        class="@if ($team->status === 'pending') border-orange-500
                                            @elseif($team->status === 'verified') border-green-500
                                            @elseif($team->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                                </span>

                                                {{ $team->status_note }}
                                                <hr
                                                    class="@if ($team->status === 'pending') border-orange-500
                                            @elseif($team->status === 'verified') border-green-500
                                            @elseif($team->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                                <span>CP: 081279776676 (Rhexsen)</span>
                                            </span>
                                        @endif
                                    </button>
                                </div>
                                <div class="flex flex-col gap-4 mb-10">
                                    <form action="{{ route('admin.team.edit.updateTeam', $team->id) }}" method="POST"
                                        id="informasi_ctf">
                                        @method('PATCH')
                                        @csrf
                                        <div class="flex flex-col gap-4">
                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Tim</label>
                                                <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                                    {{ $team->name }}
                                                </div>
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Institusi *</label>
                                                <input type="text" name="institution" required
                                                    placeholder="Masukkan institusi pendidikan Anda"
                                                    value="{{ $team->institution }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Alamat Institusi *</label>
                                                <input type="text" name="address" required
                                                    placeholder="Masukkan alamat institusi pendidikan Anda"
                                                    value="{{ $team->address }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <h3 class="font-jersey text-2xl mb-2">
                                                <span class="relative inline-block">
                                                    Informasi Dosen Pendamping
                                                    <span
                                                        class="absolute left-0 bottom-[-5px] h-[3px] w-1/2 bg-[#1B211A] rounded-lg"></span>
                                                </span>
                                            </h3>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Lengkap (Opsional)</label>
                                                <input type="text" name="teacher_name"
                                                    placeholder="Masukkan nama guru pendamping"
                                                    value="{{ $team->teacher_name }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Telepon (Opsional)</label>
                                                <input type="tel" name="teacher_phone"
                                                    placeholder="Masukkan nomor telepon guru pendamping"
                                                    value="{{ $team->teacher_phone }}"
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <button id="submitCtf" type="submit"
                                                class="disabled:opacity-50 disabled:cursor-not-allowed text-white mt-2 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-green-600 hover:opacity-90 transition ">
                                                <span class="btn-text">Simpan</span>

                                                <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="flex justify-between items-start">
                                    <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                        Berkas Pendaftaran
                                        <span
                                            class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                    </h3>
                                </div>
                                <div class="flex flex-col gap-4">
                                    <form action="{{ route('admin.ctf.upload.project', $team->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="flex flex-col font-jersey justify-center">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <label class="text-lg text-red-500">Proyek [Karya]
                                                    *</label>
                                            </div>

                                            <div class="flex w-full">
                                                <input type="file" name="file" accept=".pdf" required
                                                    class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                                @if ($team->link_proj)
                                                    <a href="{{ url('/files/' . basename($team->link_proj)) }}"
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
                                    <form action="{{ route('admin.ctf.upload.student_card', $team->id) }}" method="POST"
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
                                                @if ($team->student_card)
                                                    <a href="{{ url('/files/' . basename($team->student_card)) }}"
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
                                    <form action="{{ route('admin.ctf.upload.payment', $team->id) }}" method="POST"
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
                                                @if ($team->payment)
                                                    <a href="{{ url('/files/' . basename($team->payment)) }}"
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
                                    <form action="{{ route('admin.ctf.upload.approval_letter', $team->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="flex flex-col font-jersey justify-center">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <label class="text-lg">Surat Persetujuan Institusi *</label>
                                            </div>

                                            <div class="flex w-full">
                                                <input type="file" name="file" accept=".pdf" required
                                                    class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                                @if ($team->approval_letter)
                                                    <a href="{{ url('/files/' . basename($team->approval_letter)) }}"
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
                                    <form action="{{ route('admin.ctf.upload.follow_story_twibbon', $team->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="flex flex-col font-jersey justify-center">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <label class="text-lg">Bukti Follow, Upload Story & Twibbon *</label>
                                            </div>

                                            <div class="flex w-full">
                                                <input type="file" name="file" accept=".pdf" required
                                                    class="flex-1 border border-[#9195A4]
                                                    rounded-l-2xl border-r-0
                                                    p-3 min-w-0">
                                                @if ($team->follow_story_twibbon)
                                                    <a href="{{ url('/files/' . basename($team->follow_story_twibbon)) }}"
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

                    handleSubmit('informasi_ctf', 'submitCtf');
                    handleSubmit('addMemberForm_ctf', 'submitMemberCtf');

                    document.querySelectorAll('form[id^="updateMemberForm_ctf"]').forEach(form => {
                        const memberId = form.id.replace('updateMemberForm_ctf', '');
                        handleSubmit(form.id, 'updateMemberCtf_' + memberId);
                    });

                    document.addEventListener('DOMContentLoaded', () => {
                        const container = document.querySelector('#content > div');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    });

                    const ctfToggle = document.getElementById('ctfToggle');
                    const ctfContent = document.getElementById('ctfContent');
                    const ctfArrow = document.getElementById('ctfArrow');
                </script>
            @endif

        </section>
    @endif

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

    @if ($errors->has('competition'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('competition') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('link_proj'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('link_proj') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('link_deploy'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('link_deploy') }}", 'error');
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

    @if ($errors->has('teacher_name'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('teacher_name') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('teacher_phone'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('teacher_phone') }}", 'error');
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

@extends('layouts.main')

@section('title')
    Dashboard
@endsection

@section('content')
    @if (Auth::user()->role == 2)
        @include('partials.nav-admin')
    @else
        @include('partials.nav-participant')
    @endif

    @php
        $now = now();

        $workshopStart = config('events.workshop.start');
        $workshopEnd = config('events.workshop.end');
        $isWorkshopOpen = $now->between($workshopStart, $workshopEnd);

        $wdcStart = config('events.wdc.start');
        $wdcEnd = config('events.wdc.end');
        $isWdcOpen = $now->between($wdcStart, $wdcEnd);

        $mucStart = config('events.muc.start');
        $mucEnd = config('events.muc.end');

        $registeredWorkshop = \App\Models\Workshop::where('user_id', auth()->id())->first();
        $registeredWdc = \App\Models\Team::where('user_id', auth()->id())
            ->where('competition', 'wdc')
            ->first();
        $registeredMuc = \App\Models\Team::where('user_id', auth()->id())
            ->where('competition', 'muc')
            ->first();

        $timelineWorkshop = config('events.workshop.timeline');
        $timelineWdc = config('events.wdc.timeline');
        $timelineMuc = config('events.muc.timeline');
    @endphp

    <div x-data="{ open: false, competition: '' }">

        <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6">
            <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Acara</h1>

            <!-- Workshop -->
            <div>
                <button @if (!$isWorkshopOpen) disabled @endif @click="open = true; competition = 'Workshop'"
                    class="relative w-full h-32 max-h-4xl overflow-hidden rounded-lg shadow-lg group
                       @if (!$isWorkshopOpen) cursor-not-allowed @endif">
                    <img src="assets/bg/workshop.jpg" alt="" class="w-full h-full object-cover brightness-50">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h1
                            class="text-white font-jersey text-4xl md:text-5xl lg:text-6xl text-center transition-opacity duration-300 group-hover:opacity-0
                               {{ !$isWorkshopOpen ? '[filter:drop-shadow(0_0_5px_#DB282F)]' : '[filter:drop-shadow(0_0_5px_#FFB700)]' }}">
                            Workshop
                        </h1>

                        @if ($isWorkshopOpen)
                            <h1
                                class="text-[#FFB700] [filter:drop-shadow(0_0_2px_#FFB700)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                Daftar Workshop
                            </h1>
                        @elseif($now->lt($workshopStart))
                            <h1
                                class="text-[#ff5056] [filter:drop-shadow(0_0_5px_#DB282F)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                Belum Dibuka
                            </h1>
                        @else
                            <h1
                                class="text-[#ff5056] [filter:drop-shadow(0_0_5px_#DB282F)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                Ditutup
                            </h1>
                        @endif
                    </div>
                </button>
            </div>

            <!-- WDC & MUC -->
            <div class="flex w-full gap-3 mt-3 items-center">
                <div class="w-full">
                    <button @if (!$isWdcOpen) disabled @endif @click="open = true; competition = 'WDC'"
                        class="relative w-full h-32 max-h-4xl overflow-hidden rounded-lg shadow-lg group
                           @if (!$isWdcOpen) cursor-not-allowed @endif">
                        <img src="assets/bg/wdc.jpg" alt="" class="w-full h-full object-cover brightness-50">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <h1
                                class="text-white font-jersey text-4xl md:text-5xl lg:text-6xl text-center transition-opacity duration-300 group-hover:opacity-0
                               {{ !$isWdcOpen ? '[filter:drop-shadow(0_0_5px_#DB282F)]' : '[filter:drop-shadow(0_0_5px_#FFB700)]' }}">
                                WDC
                            </h1>

                            @if ($isWdcOpen)
                                <h1
                                    class="text-[#FFB700] [filter:drop-shadow(0_0_2px_#FFB700)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    Daftar WDC
                                </h1>
                            @elseif($now->lt($wdcStart))
                                <h1
                                    class="text-[#ff5056] [filter:drop-shadow(0_0_5px_#DB282F)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    Belum Dibuka
                                </h1>
                            @else
                                <h1
                                    class="text-[#ff5056] [filter:drop-shadow(0_0_5px_#DB282F)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    Ditutup
                                </h1>
                            @endif
                        </div>
                    </button>
                </div>

                @php $isMucOpen = $now->between($mucStart, $mucEnd); @endphp
                <div class="w-full">
                    <button @if (!$isMucOpen) disabled @endif @click="open = true; competition = 'MUC'"
                        class="relative w-full h-32 max-h-4xl overflow-hidden rounded-lg shadow-lg group
                           @if (!$isMucOpen) cursor-not-allowed @endif">
                        <img src="assets/bg/muc.jpg" alt="" class="w-full h-full object-cover brightness-50">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <h1
                                class="text-white font-jersey text-4xl md:text-5xl lg:text-6xl text-center transition-opacity duration-300 group-hover:opacity-0
                               {{ !$isMucOpen ? '[filter:drop-shadow(0_0_5px_#DB282F)]' : '[filter:drop-shadow(0_0_5px_#FFB700)]' }}">
                                MUC
                            </h1>

                            @if ($isMucOpen)
                                <h1
                                    class="text-[#FFB700] [filter:drop-shadow(0_0_2px_#FFB700)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    Daftar MUC
                                </h1>
                            @elseif($now->lt($mucStart))
                                <h1
                                    class="text-[#ff5056] [filter:drop-shadow(0_0_5px_#DB282F)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    Belum Dibuka
                                </h1>
                            @else
                                <h1
                                    class="text-[#ff5056] [filter:drop-shadow(0_0_5px_#DB282F)] m-5 font-jersey text-4xl md:text-5xl lg:text-6xl text-center absolute opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    Ditutup
                                </h1>
                            @endif
                        </div>
                    </button>
                </div>
            </div>
        </section>

        <!-- Modal -->

        <div x-show="open" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-5  bg-black text-[#1B211A] bg-opacity-50">
            <div @click.away="open = false"
                class="bg-white rounded-2xl shadow-lg w-full p-8 relative
           max-h-[90vh] overflow-y-auto"
                :class="competition === 'Workshop' ? 'max-w-xl' : 'max-w-md'">

                <button @click="open = false"
                    class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4] hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="h-4 w-4">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>

                <h2 class="text-2xl font-jersey mb-8 text-center" x-text="'Pendaftaran ' + competition "></h2>
                <form method="POST" id="pendaftaran"
                    :action="competition === 'Workshop' ? '{{ route('workshop.store') }}' : '{{ route('team.store') }}'">
                    @csrf
                    <div class="gap-5 flex flex-col">

                        <input type="hidden" name="competition" :value="competition.toLowerCase()">

                        <template x-if="competition === 'Workshop'">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <div class="flex flex-col font-jersey order-1">
                                    <label class="text-lg mb-2">Nama Lengkap</label>
                                    <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                        {{ Auth::user()->name }}
                                    </div>
                                </div>

                                <div class="flex flex-col font-jersey order-4 md:order-2">
                                    <label class="text-lg mb-2">Gender *</label>
                                    <div class="flex gap-6 items-center h-full">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="gender" value="pria" required
                                                class="accent-black w-5 h-5">
                                            <span>Pria</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="gender" value="perempuan" required
                                                class="accent-black w-5 h-5">
                                            <span>Perempuan</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex flex-col font-jersey order-2 md:order-3">
                                    <label class="text-lg mb-2">Institusi *</label>
                                    <input type="text" name="institution" required
                                        placeholder="Masukkan institusi pendidikan Anda"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col font-jersey order-5 md:order-4">
                                    <label class="text-lg mb-2">Tanggal Lahir *</label>
                                    <input type="date" name="birth_date" required
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col font-jersey md:col-span-2 order-3 md:order-5">
                                    <label class="text-lg mb-2">Telepon *</label>
                                    <input type="tel" name="phone" required placeholder="Masukkan nomor telepon Anda"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                            </div>
                        </template>


                        <template x-if="competition === 'WDC'">
                            <div class="flex flex-col gap-4">
                                <div class="flex flex-col font-jersey">
                                    <label class="text-lg mb-2">Nama Tim *</label>
                                    <input type="text" name="name" required placeholder="Masukkan nama tim Anda"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col font-jersey">
                                    <label class="text-lg mb-2">Institusi *</label>
                                    <input type="text" name="institution" required
                                        placeholder="Masukkan institusi pendidikan Anda"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>
                            </div>
                        </template>

                        <template x-if="competition === 'MUC'">
                            <div class="flex flex-col gap-4">
                                <div class="flex flex-col font-jersey">
                                    <label class="text-lg mb-2">Nama Tim *</label>
                                    <input type="text" name="name" required placeholder="Masukkan nama tim Anda"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col font-jersey">
                                    <label class="text-lg mb-2">Institusi *</label>
                                    <input type="text" name="institution" required
                                        placeholder="Masukkan institusi pendidikan Anda"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col font-jersey">
                                    <label class="text-lg mb-2">Nama Lengkap Pendamping (Opsional)</label>
                                    <input type="text" name="teacher_name" placeholder="Masukkan nama guru pendamping"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col font-jersey">
                                    <label class="text-lg mb-2">Nomor Telepon Pendamping (Opsional)</label>
                                    <input type="tel" name="teacher_phone"
                                        placeholder="Masukkan nomor telepon guru pendamping"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                            </div>
                        </template>


                        <label class="flex gap-5 text-[#1B211A] font-jersey text-md items-center">
                            <input type="checkbox" class="w-8 h-8 accent-yellow-600" id="agree">
                            <span
                                x-html="`Saya telah membaca dan menyetujui
        <a href='${competition === 'MUC'
            ? 'https://drive.google.com/file/d/1AZcymO9-PX-CIDlXpxLzL3k-BjpJXYJA/view?usp=drivesdk'
            : 'https://bit.ly/RulebookWDC2026'}'
            class='text-blue-600 underline' target='_blank'>
            Rulebook
        </a> sebagai panduan resmi dalam mengikuti ${competition}.`">
                            </span>
                        </label>


                        <button id="submitBtn" type="submit" disabled
                            class="disabled:opacity-40 disabled:cursor-not-allowed text-[#1B211A] mt-2 hover:text-white font-jersey text-xl p-2 lg:p-3 flex items-center justify-center rounded-2xl bg-[#FFB700] hover:opacity-90 transition ">
                            <span class="btn-text">Daftar</span>

                            <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <section class="bg-white max-w-7xl mx-auto px-6 py-6 mb-10">
        <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Acara Saya</h1>
        @if (!$registeredWorkshop && !$registeredWdc && !$registeredMuc)
            <div
                class="w-full flex items-center justify-between font-jersey text-xl md:text-2xl mb-6
           bg-gray-50 border border-l-8 border-gray-400 p-4 rounded-lg text-[#1B211A] shadow-sm">
                <span>Anda belum terdaftar pada acara apa pun saat ini.</span>
            </div>
        @endif
        @if ($registeredWorkshop)
            <button id="toggle"
                class="w-full flex items-center justify-between font-jersey text-3xl bg-gray-100 p-3 rounded-lg text-[#1B211A]">
                <span>Workshop</span>
                <svg id="arrow" class="w-6 h-6 transition-transform duration-300" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="content" class=" transition-all duration-300 mt-6 mb-10 text-[#1B211A]">
                <div class="overflow-x-auto mb-6 relative" id="timelineContainerWorkshop">
                    <div class="flex items-start w-max px-4 py-4 relative">
                        @foreach ($timelineWorkshop as $index => $step)
                            @php
                                $isCompleted = $now->greaterThan($step['end_date']);
                                $isActive =
                                    $now->lessThanOrEqualTo($step['end_date']) &&
                                    ($index == 0 || $now->greaterThan($timelineWorkshop[$index - 1]['end_date']));
                                $stepNumber = $index + 1;
                            @endphp

                            <div class="flex flex-col items-center min-w-[200px] relative z-10"
                                @if ($isActive) id="activeStepWorkshop" @endif>
                                <div class="w-8 h-8 flex items-center justify-center rounded-lg
        border-2
        {{ $isCompleted ? 'border-purple-700 bg-purple-700 text-white' : ($isActive ? 'border-purple-700 bg-white text-purple-700' : 'border-gray-300 bg-white text-gray-400') }}"
                                    @if ($isActive && !$isCompleted) style="box-shadow: 0 0 0 5px rgba(126, 34, 206, 0.2);" @endif>
                                    {{ $isCompleted ? '✓' : $stepNumber }}
                                </div>
                                <p
                                    class="mt-2 text-center text-sm md:text-base font-semibold {{ $isCompleted ? 'text-purple-700' : 'text-gray-700' }}">
                                    {{ $step['title'] }}</p>
                                <p class="text-gray-400 text-xs md:text-sm text-center">{{ $step['desc'] }}</p>
                            </div>

                            @if (!$loop->last)
                                <div class="h-0.5 mt-4 flex-shrink-0"
                                    style="width:5%; background-color: {{ $isCompleted ? '#7E22CE' : '#9CA3AF' }};">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div @class([
                    'relative w-full mx-auto mb-6',
                    'px-14 lg:px-20' => $workshopAnnouncements->count() > 1,
                ])>
                    @if ($workshopAnnouncements->count() > 1)
                        <button id="prevBtn"
                            class="absolute left-0 top-1/2 -translate-y-1/2 z-10 p-3 bg-yellow-100 text-[#1B211A] rounded-md shadow">
                            &#8592;
                        </button>
                    @endif

                    <div id="slider" class="overflow-hidden relative">
                        <div class="flex transition-transform duration-300" id="slides">
                            @foreach ($workshopAnnouncements as $announcement)
                                <div
                                    class="min-w-full p-6 rounded-lg bg-yellow-100 border border-l-8 border-yellow-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pengumuman |
                                        {{ $announcement->created_at->format('d M Y') }}</h4>
                                    <div class="rich-content text-[#1B211A] text-sm break-words">
                                        {!! $announcement->content !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>



                    @if ($workshopAnnouncements->count() > 1)
                        <button id="nextBtn"
                            class="absolute right-0 top-1/2 -translate-y-1/2 z-10 p-3 bg-yellow-100 text-[#1B211A] rounded-md shadow">
                            &#8594;
                        </button>
                    @endif
                </div>

                <div class="flex flex-col-reverse lg:flex-row gap-6">
                    <div class="flex-1 flex flex-col gap-4">
                        <form action="{{ route('workshop.updatePersonal') }}" method="POST" id="informasi_workshop">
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
                                            {{ Auth::user()->name }}
                                        </div>
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Institusi *</label>
                                        <input type="text" name="institution" required
                                            placeholder="Masukkan institusi pendidikan Anda"
                                            value="{{ $registeredWorkshop->institution }}"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Nomor Telepon *</label>
                                        <input type="tel" name="phone" required
                                            placeholder="Masukkan nomor telepon Anda"
                                            value="{{ $registeredWorkshop->phone }}"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Gender *</label>
                                        <div class="flex gap-6 items-center h-8">
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="gender" value="pria"
                                                    class="accent-black w-5 h-5"
                                                    {{ isset($registeredWorkshop) && $registeredWorkshop->gender === 'pria' ? 'checked' : '' }}>
                                                <span>Pria</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="gender" value="perempuan"
                                                    class="accent-black w-5 h-5"
                                                    {{ isset($registeredWorkshop) && $registeredWorkshop->gender === 'perempuan' ? 'checked' : '' }}>
                                                <span>Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="flex flex-col font-jersey">
                                        <label class="text-lg mb-2">Tanggal Lahir *</label>
                                        <input type="date" name="birth_date"
                                            value="{{ $registeredWorkshop->birth_date }}" required
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>

                                    <button id="submitWorkshop" type="submit"
                                        @if (!$isWorkshopOpen) disabled @endif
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
                                        @if ($registeredWorkshop->status === 'pending') border-orange-500 bg-orange-100 text-orange-800
                                        @elseif($registeredWorkshop->status === 'verified') border-green-500 bg-green-100 text-green-800
                                        @elseif($registeredWorkshop->status === 'revision') border-red-500 bg-red-100 text-red-800
                                        @else border-gray-500 bg-gray-100 text-gray-800 @endif">

                                    <span>{{ ucfirst($registeredWorkshop->status) }}</span>

                                    <span
                                        class="flex items-center justify-center w-4 h-4 rounded-full border border-current text-current text-xs font-bold">
                                        i
                                    </span>

                                    @if ($registeredWorkshop->status_note)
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
                                            @if ($registeredWorkshop->status === 'pending') border-orange-500 bg-orange-100
                                            @elseif($registeredWorkshop->status === 'verified') border-green-500 bg-green-100
                                            @elseif($registeredWorkshop->status === 'revision') border-red-500 bg-red-100
                                            @else border-gray-500 bg-gray-100 @endif">
                                            <span>Catatan Admin</span>
                                            <span>
                                                <hr
                                                    class="@if ($registeredWorkshop->status === 'pending') border-orange-500
                                            @elseif($registeredWorkshop->status === 'verified') border-green-500
                                            @elseif($registeredWorkshop->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                            </span>
                                            {{ $registeredWorkshop->status_note }}
                                            <hr
                                                class="@if ($registeredWorkshop->status === 'pending') border-orange-500
                                            @elseif($registeredWorkshop->status === 'verified') border-green-500
                                            @elseif($registeredWorkshop->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                            <span>CP: 085342420678 (Riandy)</span>
                                        </span>
                                    @endif
                                </button>
                            </div>
                            @if (
                                !$registeredWorkshop->ktm ||
                                    !$registeredWorkshop->payment ||
                                    !$registeredWorkshop->twibbon ||
                                    !$registeredWorkshop->follow_story)
                                <div
                                    class="min-w-full p-4 mb-5 rounded-lg bg-red-100 border border-l-8 border-red-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pemberitahuan</h4>
                                    <p class="text-[#1B211A] text-sm">
                                        Berkas Anda belum lengkap. Silakan lengkapi semua dokumen agar proses pendaftaran
                                        berjalan lancar.
                                    </p>
                                </div>
                            @else
                                <div
                                    class="min-w-full p-4 mb-5 rounded-lg bg-green-100 border border-l-8 border-green-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pemberitahuan</h4>
                                    <p class="text-[#1B211A] text-sm">
                                        Semua berkas Anda telah lengkap. Silakan tunggu, berkas Anda sedang
                                        diverifikasi oleh admin.
                                    </p>
                                </div>
                            @endif
                            <div class="flex flex-col gap-4">
                                <form action="{{ route('workshop.upload.ktm') }}" method="POST"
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
                                            @if ($registeredWorkshop->ktm)
                                                <a href="{{ url('/files/' . basename($registeredWorkshop->ktm)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>

                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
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
                                <form action="{{ route('workshop.upload.payment') }}" method="POST"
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
                                            @if ($registeredWorkshop->payment)
                                                <a href="{{ url('/files/' . basename($registeredWorkshop->payment)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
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
                                <form action="{{ route('workshop.upload.twibbon') }}" method="POST"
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
                                            @if ($registeredWorkshop->twibbon)
                                                <a href="{{ url('/files/' . basename($registeredWorkshop->twibbon)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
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
                                <form action="{{ route('workshop.upload.follow_story') }}" method="POST"
                                    enctype="multipart/form-data">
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
                                            @if ($registeredWorkshop->follow_story)
                                                <a href="{{ url('/files/' . basename($registeredWorkshop->follow_story)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWorkshopOpen) disabled @endif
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

                const toggle = document.getElementById('toggle');
                const content = document.getElementById('content');
                const arrow = document.getElementById('arrow');

                toggle.addEventListener('click', () => {
                    content.classList.toggle('hidden');
                    arrow.classList.toggle('rotate-180');
                });

                const slides = document.getElementById('slides');
                const prevBtn = document.getElementById('prevBtn');
                const nextBtn = document.getElementById('nextBtn');
                const totalSlides = slides.children.length;
                let currentIndex = totalSlides - 1;

                function updateSlide() {
                    slides.style.transform = `translateX(-${currentIndex * 100}%)`;
                }

                updateSlide();

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                        updateSlide();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        currentIndex = (currentIndex + 1) % totalSlides;
                        updateSlide();
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    const activeStep = document.getElementById('activeStepWorkshop');
                    const container = document.getElementById('timelineContainerWorkshop');

                    if (!activeStep || !container) return;

                    const stepRect = activeStep.getBoundingClientRect();
                    const containerRect = container.getBoundingClientRect();

                    const stepCenter =
                        stepRect.left - containerRect.left + stepRect.width / 2;

                    const containerCenter = container.clientWidth / 2;

                    container.scrollLeft += stepCenter - containerCenter;
                });
            </script>
        @endif
        @if ($registeredWdc)
            <button id="wdcToggle"
                class="w-full flex items-center justify-between font-jersey text-3xl bg-gray-100 p-3 rounded-lg text-[#1B211A] mt-5">
                <span>WDC</span>
                <svg id="wdcArrow" class="w-6 h-6 transition-transform duration-300" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="wdcContent" class=" transition-all duration-300 mt-6 mb-10 text-[#1B211A]">
                <div class="overflow-x-auto mt-5 mb-6 relative" id="timelineContainerWdc">
                    <div class="flex items-start w-max px-4 py-4 relative">
                        @foreach ($timelineWdc as $index => $step)
                            @php
                                $isCompleted = $now->greaterThan($step['end_date']);
                                $isActive =
                                    $now->lessThanOrEqualTo($step['end_date']) &&
                                    ($index == 0 || $now->greaterThan($timelineWdc[$index - 1]['end_date']));
                                $stepNumber = $index + 1;
                            @endphp

                            <div class="flex flex-col items-center min-w-[200px] relative z-10"
                                @if ($isActive) id="activeStepWdc" @endif>
                                <div class="w-8 h-8 flex items-center justify-center rounded-lg
        border-2
        {{ $isCompleted ? 'border-purple-700 bg-purple-700 text-white' : ($isActive ? 'border-purple-700 bg-white text-purple-700' : 'border-gray-300 bg-white text-gray-400') }}"
                                    @if ($isActive && !$isCompleted) style="box-shadow: 0 0 0 5px rgba(126, 34, 206, 0.2);" @endif>
                                    {{ $isCompleted ? '✓' : $stepNumber }}
                                </div>
                                <p
                                    class="mt-2 text-center text-sm md:text-base font-semibold {{ $isCompleted ? 'text-purple-700' : 'text-gray-700' }}">
                                    {{ $step['title'] }}</p>
                                <p class="text-gray-400 text-xs md:text-sm text-center">{{ $step['desc'] }}</p>
                            </div>

                            @if (!$loop->last)
                                <div class="h-0.5 mt-4 flex-shrink-0"
                                    style="width:5%; background-color: {{ $isCompleted ? '#7E22CE' : '#9CA3AF' }};">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div @class([
                    'relative w-full mx-auto mb-6',
                    'px-14 lg:px-20' => $wdcAnnouncements->count() > 1,
                ])>
                    @if ($wdcAnnouncements->count() > 1)
                        <button id="wdcPrevBtn"
                            class="absolute left-0 top-1/2 -translate-y-1/2 z-10 p-3 bg-yellow-100 text-[#1B211A] rounded-md shadow">
                            &#8592;
                        </button>
                    @endif

                    <div id="wdcSlider" class="overflow-hidden relative">
                        <div class="flex transition-transform duration-300" id="wdcSlides">
                            @foreach ($wdcAnnouncements as $announcement)
                                <div
                                    class="min-w-full p-6 rounded-lg bg-yellow-100 border border-l-8 border-yellow-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pengumuman |
                                        {{ $announcement->created_at->format('d M Y') }}</h4>
                                    <div class="rich-content text-[#1B211A] text-sm break-words">
                                        {!! $announcement->content !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($wdcAnnouncements->count() > 1)
                        <button id="wdcNextBtn"
                            class="absolute right-0 top-1/2 -translate-y-1/2 z-10 p-3 bg-yellow-100 text-[#1B211A] rounded-md shadow">
                            &#8594;
                        </button>
                    @endif
                </div>

                <div class="flex flex-col-reverse lg:flex-row gap-6">
                    <div class="flex-1 flex flex-col gap-5">
                        @foreach ($registeredWdc->members as $index => $member)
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
                                        <form action="{{ route('wdc.team.destroyMember', $member->id) }}" method="POST">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="member_id" value="{{ $member->id }}">

                                            <button @if (!$isWdcOpen) disabled @endif
                                                class="disabled:opacity-50 disabled:cursor-not-allowed font-jersey button border-red-500  bg-red-100 text-red-800 border border-l-8 px-4 rounded-lg">
                                                Hapus dari Tim
                                            </button>
                                        </form>

                                    </div>
                                @endif

                                <form id="updateMemberForm_wdc{{ $member->id }}"
                                    action="{{ route('wdc.team.updateMember', $member->id) }}" method="POST">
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
                                            <input type="tel" name="phone" value="{{ $member->phone }}" required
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
                                            @if (!$isWdcOpen) disabled @endif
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
                        @if ($registeredWdc->members->count() < 3)
                            <div x-data="{ openAddMember: false }">
                                <button type="button" @click="openAddMember = true"
                                    @if (!$isWdcOpen) disabled @endif
                                    class="w-full disabled:opacity-50 disabled:cursor-not-allowed
               text-white mt-2 font-jersey text-xl p-3
               rounded-2xl bg-blue-600 hover:opacity-90 transition">
                                    Tambah anggota [{{ $registeredWdc->members->count() }}/3]
                                </button>

                                <div x-show="openAddMember" x-cloak
                                    class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                                    <div @click.away="openAddMember = false"
                                        class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8 relative max-h-[90vh] overflow-y-auto">

                                        <button @click="openAddMember = false"
                                            class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                   hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">
                                            ✕
                                        </button>

                                        <h2 class="text-2xl font-jersey mb-6 text-center">
                                            Tambah Anggota
                                        </h2>

                                        <form id="addMemberForm_wdc" method="POST"
                                            action="{{ route('wdc.team.addMember') }}" class="flex flex-col gap-4">
                                            @csrf
                                            <input type="hidden" name="team_id" value="{{ $registeredWdc->id }}">

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Lengkap*</label>
                                                <input type="text" name="name" required
                                                    placeholder="Masukkan nama anggota"
                                                    class="p-3 rounded-2xl border border-[#9195A4]
                           focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nomor Telepon *</label>
                                                <input type="tel" name="phone" required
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
                                                        <input type="radio" name="gender" value="perempuan" required
                                                            class="accent-black w-5 h-5">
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
                                                @if (!$isWdcOpen) disabled @endif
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
                                        @if ($registeredWdc->status === 'pending') border-orange-500 bg-orange-100 text-orange-800
                                        @elseif($registeredWdc->status === 'verified') border-green-500 bg-green-100 text-green-800
                                        @elseif($registeredWdc->status === 'revision') border-red-500 bg-red-100 text-red-800
                                        @else border-gray-500 bg-gray-100 text-gray-800 @endif">

                                    <span>{{ ucfirst($registeredWdc->status) }}</span>

                                    <span
                                        class="flex items-center justify-center w-4 h-4 rounded-full border border-current text-current text-xs font-bold">
                                        i
                                    </span>

                                    @if ($registeredWdc->status_note)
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
                                            @if ($registeredWdc->status === 'pending') border-orange-500 bg-orange-100
                                            @elseif($registeredWdc->status === 'verified') border-green-500 bg-green-100
                                            @elseif($registeredWdc->status === 'revision') border-red-500 bg-red-100
                                            @else border-gray-500 bg-gray-100 @endif">
                                            <span>Catatan Admin</span>
                                            <span>
                                                <hr
                                                    class="@if ($registeredWdc->status === 'pending') border-orange-500
                                            @elseif($registeredWdc->status === 'verified') border-green-500
                                            @elseif($registeredWdc->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">

                                            </span>
                                            {{ $registeredWdc->status_note }}
                                            <hr
                                                class="@if ($registeredWdc->status === 'pending') border-orange-500
                                            @elseif($registeredWdc->status === 'verified') border-green-500
                                            @elseif($registeredWdc->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                            <span>CP: 081231162826 (Cindy)</span>
                                        </span>
                                    @endif
                                </button>
                            </div>
                            <div class="flex flex-col gap-4 mb-10">
                                <form action="{{ route('wdc.team.updateTeam') }}" method="POST" id="informasi_wdc">
                                    @method('PATCH')
                                    @csrf
                                    <div class="flex flex-col gap-4">
                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Nama Tim</label>
                                            <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                                {{ $registeredWdc->name }}
                                            </div>
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Institusi *</label>
                                            <input type="text" name="institution" required
                                                placeholder="Masukkan institusi pendidikan Anda"
                                                value="{{ $registeredWdc->institution }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Alamat Institusi *</label>
                                            <input type="text" name="address" required
                                                placeholder="Masukkan alamat institusi pendidikan Anda"
                                                value="{{ $registeredWdc->address }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2 text-red-500">Link Proyek [Repo GitHub Publik]
                                                *</label>
                                            <input type="url" name="link_proj"
                                                placeholder="Masukkan link repository GitHub Anda"
                                                value="{{ $registeredWdc->link_proj }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2 text-red-500">Link Deploy Website *</label>
                                            <input type="url" name="link_deploy"
                                                placeholder="Masukkan link deploy hasil website Anda"
                                                value="{{ $registeredWdc->link_deploy }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <button id="submitWdc" type="submit"
                                            @if (!$isWdcOpen) disabled @endif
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
                                </form>
                            </div>

                            <div class="flex justify-between items-start">
                                <h3 class="font-jersey text-2xl mb-6 relative inline-block">
                                    Berkas Pendaftaran
                                    <span
                                        class="absolute left-0 bottom-[-5px] rounded-lg h-[3px] w-1/2 bg-[#1B211A]"></span>
                                </h3>
                            </div>
                            @if (
                                !$registeredWdc->ktm ||
                                    !$registeredWdc->payment ||
                                    !$registeredWdc->approval_letter ||
                                    !$registeredWdc->follow_story_twibbon)
                                <div
                                    class="min-w-full p-4 mb-5 rounded-lg bg-red-100 border border-l-8 border-red-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pemberitahuan</h4>
                                    <p class="text-[#1B211A] text-sm">
                                        Berkas Anda belum lengkap. Silakan lengkapi semua dokumen agar proses pendaftaran
                                        berjalan lancar.
                                    </p>
                                </div>
                            @else
                                <div
                                    class="min-w-full p-4 mb-5 rounded-lg bg-green-100 border border-l-8 border-green-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pemberitahuan</h4>
                                    <p class="text-[#1B211A] text-sm">
                                        Semua berkas Anda telah lengkap. Silakan tunggu, berkas Anda sedang
                                        diverifikasi oleh admin.
                                    </p>
                                </div>
                            @endif
                            <div class="flex flex-col gap-4">
                                <form action="{{ route('wdc.upload.ktm') }}" method="POST"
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
                                            @if ($registeredWdc->ktm)
                                                <a href="{{ url('/files/' . basename($registeredWdc->ktm)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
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
                                <form action="{{ route('wdc.upload.payment') }}" method="POST"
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
                                            @if ($registeredWdc->payment)
                                                <a href="{{ url('/files/' . basename($registeredWdc->payment)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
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
                                <form action="{{ route('wdc.upload.approval_letter') }}" method="POST"
                                    enctype="multipart/form-data">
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
                                            @if ($registeredWdc->approval_letter)
                                                <a href="{{ url('/files/' . basename($registeredWdc->approval_letter)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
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
                                <form action="{{ route('wdc.upload.follow_story_twibbon') }}" method="POST"
                                    enctype="multipart/form-data">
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
                                            @if ($registeredWdc->follow_story_twibbon)
                                                <a href="{{ url('/files/' . basename($registeredWdc->follow_story_twibbon)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isWdcOpen) disabled @endif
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

                const wdcSlides = document.getElementById('wdcSlides');
                const wdcPrevBtn = document.getElementById('wdcPrevBtn');
                const wdcNextBtn = document.getElementById('wdcNextBtn');
                const wdcTotalSlides = wdcSlides.children.length;

                let wdcCurrentIndex = wdcTotalSlides - 1;

                function wdcUpdateSlide() {
                    wdcSlides.style.transform = `translateX(-${wdcCurrentIndex * 100}%)`;
                }

                wdcUpdateSlide();

                if (wdcPrevBtn) {
                    wdcPrevBtn.addEventListener('click', () => {
                        wdcCurrentIndex = (wdcCurrentIndex - 1 + wdcTotalSlides) % wdcTotalSlides;
                        wdcUpdateSlide();
                    });
                }

                if (wdcNextBtn) {
                    wdcNextBtn.addEventListener('click', () => {
                        wdcCurrentIndex = (wdcCurrentIndex + 1) % wdcTotalSlides;
                        wdcUpdateSlide();
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    const activeStep = document.getElementById('activeStepWdc');
                    const container = document.getElementById('timelineContainerWdc');

                    if (!activeStep || !container) return;

                    const stepRect = activeStep.getBoundingClientRect();
                    const containerRect = container.getBoundingClientRect();

                    const stepCenter =
                        stepRect.left - containerRect.left + stepRect.width / 2;

                    const containerCenter = container.clientWidth / 2;

                    container.scrollLeft += stepCenter - containerCenter;
                });
            </script>
        @endif
        @if ($registeredMuc)
            <button id="mucToggle"
                class="w-full flex items-center justify-between font-jersey text-3xl bg-gray-100 p-3 rounded-lg text-[#1B211A] mt-5">
                <span>MUC</span>
                <svg id="mucArrow" class="w-6 h-6 transition-transform duration-300" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="mucContent" class=" transition-all duration-300 mt-6 mb-10 text-[#1B211A]">
                <div class="overflow-x-auto mt-5 mb-6 relative" id="timelineContainerMuc">
                    <div class="flex items-start w-max px-4 py-4 relative">
                        @foreach ($timelineMuc as $index => $step)
                            @php
                                $isCompleted = $now->greaterThan($step['end_date']);
                                $isActive =
                                    $now->lessThanOrEqualTo($step['end_date']) &&
                                    ($index == 0 || $now->greaterThan($timelineMuc[$index - 1]['end_date']));
                                $stepNumber = $index + 1;
                            @endphp

                            <div class="flex flex-col items-center min-w-[200px] relative z-10"
                                @if ($isActive) id="activeStepMuc" @endif>
                                <div class="w-8 h-8 flex items-center justify-center rounded-lg
        border-2
        {{ $isCompleted ? 'border-purple-700 bg-purple-700 text-white' : ($isActive ? 'border-purple-700 bg-white text-purple-700' : 'border-gray-300 bg-white text-gray-400') }}"
                                    @if ($isActive && !$isCompleted) style="box-shadow: 0 0 0 5px rgba(126, 34, 206, 0.2);" @endif>
                                    {{ $isCompleted ? '✓' : $stepNumber }}
                                </div>
                                <p
                                    class="mt-2 text-center text-sm md:text-base font-semibold {{ $isCompleted ? 'text-purple-700' : 'text-gray-700' }}">
                                    {{ $step['title'] }}</p>
                                <p class="text-gray-400 text-xs md:text-sm text-center">{{ $step['desc'] }}</p>
                            </div>

                            @if (!$loop->last)
                                <div class="h-0.5 mt-4 flex-shrink-0"
                                    style="width:5%; background-color: {{ $isCompleted ? '#7E22CE' : '#9CA3AF' }};">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div @class([
                    'relative w-full mx-auto mb-6',
                    'px-14 lg:px-20' => $mucAnnouncements->count() > 1,
                ])>
                    @if ($mucAnnouncements->count() > 1)
                        <button id="mucPrevBtn"
                            class="absolute left-0 top-1/2 -translate-y-1/2 z-10 p-3 bg-yellow-100 text-[#1B211A] rounded-md shadow">
                            &#8592;
                        </button>
                    @endif

                    <div id="mucSlider" class="overflow-hidden relative">
                        <div class="flex transition-transform duration-300" id="mucSlides">
                            @foreach ($mucAnnouncements as $announcement)
                                <div
                                    class="min-w-full p-6 rounded-lg bg-yellow-100 border border-l-8 border-yellow-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pengumuman |
                                        {{ $announcement->created_at->format('d M Y') }}</h4>
                                    <div class="rich-content text-[#1B211A] text-sm break-words">
                                        {!! $announcement->content !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($mucAnnouncements->count() > 1)
                        <button id="mucNextBtn"
                            class="absolute right-0 top-1/2 -translate-y-1/2 z-10 p-3 bg-yellow-100 text-[#1B211A] rounded-md shadow">
                            &#8594;
                        </button>
                    @endif
                </div>

                <div class="flex flex-col-reverse lg:flex-row gap-6">
                    <div class="flex-1 flex flex-col gap-5">
                        @foreach ($registeredMuc->members as $index => $member)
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
                                        <form action="{{ route('muc.team.destroyMember', $member->id) }}" method="POST">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="member_id" value="{{ $member->id }}">

                                            <button @if (!$isMucOpen) disabled @endif
                                                class="disabled:opacity-50 disabled:cursor-not-allowed font-jersey button border-red-500  bg-red-100 text-red-800 border border-l-8 px-4 rounded-lg">
                                                Hapus dari Tim
                                            </button>
                                        </form>

                                    </div>
                                @endif

                                <form id="updateMemberForm_muc{{ $member->id }}"
                                    action="{{ route('muc.team.updateMember', $member->id) }}" method="POST">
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
                                            <input type="tel" name="phone" value="{{ $member->phone }}" required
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

                                        <button id="updateMemberMuc_{{ $member->id }}" type="submit"
                                            @if (!$isMucOpen) disabled @endif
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
                        @if ($registeredMuc->members->count() < 2)
                            <div x-data="{ openAddMember: false }">
                                <button type="button" @click="openAddMember = true"
                                    @if (!$isMucOpen) disabled @endif
                                    class="w-full disabled:opacity-50 disabled:cursor-not-allowed
           text-white mt-2 font-jersey text-xl p-3
           rounded-2xl bg-blue-600 hover:opacity-90 transition">
                                    Tambah anggota [{{ $registeredMuc->members->count() }}/2]
                                </button>

                                <div x-show="openAddMember" x-cloak
                                    class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                                    <div @click.away="openAddMember = false"
                                        class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8 relative max-h-[90vh] overflow-y-auto">

                                        <button @click="openAddMember = false"
                                            class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
               hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">
                                            ✕
                                        </button>

                                        <h2 class="text-2xl font-jersey mb-6 text-center">
                                            Tambah Anggota
                                        </h2>

                                        <form id="addMemberForm_muc" method="POST"
                                            action="{{ route('muc.team.addMember') }}" class="flex flex-col gap-4">
                                            @csrf
                                            <input type="hidden" name="team_id" value="{{ $registeredMuc->id }}">

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nama Lengkap *</label>
                                                <input type="text" name="name" required
                                                    placeholder="Masukkan nama anggota"
                                                    class="p-3 rounded-2xl border border-[#9195A4]
                   focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Nomor Telepon *</label>
                                                <input type="tel" name="phone" required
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
                                                        <input type="radio" name="gender" value="perempuan" required
                                                            class="accent-black w-5 h-5">
                                                        <span>Perempuan</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="flex flex-col font-jersey">
                                                <label class="text-lg mb-2">Tanggal Lahir *</label>
                                                <input type="date" name="birth_date" required
                                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                            </div>

                                            <button id="submitMemberMuc" type="submit"
                                                @if (!$isMucOpen) disabled @endif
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
                    @if ($registeredMuc->status === 'pending') border-orange-500 bg-orange-100 text-orange-800
                    @elseif($registeredMuc->status === 'verified') border-green-500 bg-green-100 text-green-800
                    @elseif($registeredMuc->status === 'revision') border-red-500 bg-red-100 text-red-800
                    @else border-gray-500 bg-gray-100 text-gray-800 @endif">

                                    <span>{{ ucfirst($registeredMuc->status) }}</span>

                                    <span
                                        class="flex items-center justify-center w-4 h-4 rounded-full border border-current text-current text-xs font-bold">
                                        i
                                    </span>

                                    @if ($registeredMuc->status_note)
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
                        @if ($registeredMuc->status === 'pending') border-orange-500 bg-orange-100
                        @elseif($registeredMuc->status === 'verified') border-green-500 bg-green-100
                        @elseif($registeredMuc->status === 'revision') border-red-500 bg-red-100
                        @else border-gray-500 bg-gray-100 @endif">
                                            <span>Catatan Admin</span>
                                            <span>
                                                <hr
                                                    class="@if ($registeredMuc->status === 'pending') border-orange-500
                                @elseif($registeredMuc->status === 'verified') border-green-500
                                @elseif($registeredMuc->status === 'revision') border-red-500
                                @else border-gray-500 @endif">
                                            </span>
                                            {{ $registeredMuc->status_note }}
                                            <hr
                                                class="@if ($registeredMuc->status === 'pending') border-orange-500
                                            @elseif($registeredMuc->status === 'verified') border-green-500
                                            @elseif($registeredMuc->status === 'revision') border-red-500
                                            @else border-gray-500 @endif">
                                            <span>CP: 081279776676 (Rhexsen)</span>
                                        </span>
                                    @endif
                                </button>
                            </div>
                            <div class="flex flex-col gap-4 mb-10">
                                <form action="{{ route('muc.team.updateTeam') }}" method="POST" id="informasi_muc">
                                    @method('PATCH')
                                    @csrf
                                    <div class="flex flex-col gap-4">
                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Nama Tim</label>
                                            <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">
                                                {{ $registeredMuc->name }}
                                            </div>
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Institusi *</label>
                                            <input type="text" name="institution" required
                                                placeholder="Masukkan institusi pendidikan Anda"
                                                value="{{ $registeredMuc->institution }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Alamat Institusi *</label>
                                            <input type="text" name="address" required
                                                placeholder="Masukkan alamat institusi pendidikan Anda"
                                                value="{{ $registeredMuc->address }}"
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
                                                value="{{ $registeredMuc->teacher_name }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <div class="flex flex-col font-jersey">
                                            <label class="text-lg mb-2">Telepon (Opsional)</label>
                                            <input type="tel" name="teacher_phone"
                                                placeholder="Masukkan nomor telepon guru pendamping"
                                                value="{{ $registeredMuc->teacher_phone }}"
                                                class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:outline-none focus:ring-2 focus:ring-black">
                                        </div>

                                        <button id="submitMuc" type="submit"
                                            @if (!$isMucOpen) disabled @endif
                                            class="disabled:opacity-50 disabled:cursor-not-allowed text-white mt-2 font-jersey text-xl p-3 flex items-center justify-center rounded-2xl bg-green-600 hover:opacity-90 transition ">
                                            <span class="btn-text">Simpan</span>

                                            <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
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
                            @if (
                                !$registeredMuc->student_card ||
                                    !$registeredMuc->payment ||
                                    !$registeredMuc->approval_letter ||
                                    !$registeredMuc->follow_story_twibbon ||
                                    !$registeredMuc->link_proj)
                                <div
                                    class="min-w-full p-4 mb-5 rounded-lg bg-red-100 border border-l-8 border-red-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pemberitahuan</h4>
                                    <p class="text-[#1B211A] text-sm">
                                        Berkas Anda belum lengkap. Silakan lengkapi semua dokumen agar proses pendaftaran
                                        berjalan lancar.
                                    </p>
                                </div>
                            @else
                                <div
                                    class="min-w-full p-4 mb-5 rounded-lg bg-green-100 border border-l-8 border-green-500 shadow">
                                    <h4 class="font-jersey text-lg text-[#1B211A] mb-1">Pemberitahuan</h4>
                                    <p class="text-[#1B211A] text-sm">
                                        Semua berkas Anda telah lengkap. Silakan tunggu, berkas Anda sedang
                                        diverifikasi oleh admin.
                                    </p>
                                </div>
                            @endif
                            <div class="flex flex-col gap-4">
                                <form action="{{ route('muc.upload.project') }}" method="POST"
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
                                            @if ($registeredMuc->link_proj)
                                                <a href="{{ url('/files/' . basename($registeredMuc->link_proj)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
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

                                <form action="{{ route('muc.upload.student_card') }}" method="POST"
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
                                            @if ($registeredMuc->student_card)
                                                <a href="{{ url('/files/' . basename($registeredMuc->student_card)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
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

                                <form action="{{ route('muc.upload.payment') }}" method="POST"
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
                                            @if ($registeredMuc->payment)
                                                <a href="{{ url('/files/' . basename($registeredMuc->payment)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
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

                                <form action="{{ route('muc.upload.approval_letter') }}" method="POST"
                                    enctype="multipart/form-data">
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
                                            @if ($registeredMuc->approval_letter)
                                                <a href="{{ url('/files/' . basename($registeredMuc->approval_letter)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit" @if (!$isMucOpen) disabled @endif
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

                                <form action="{{ route('muc.upload.follow_story_twibbon') }}" method="POST"
                                    enctype="multipart/form-data">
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
                                            @if ($registeredMuc->follow_story_twibbon)
                                                <a href="{{ url('/files/' . basename($registeredMuc->follow_story_twibbon)) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-center
                                                        px-5 text-lg text-white bg-blue-600
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-none
                                                        -ml-px hover:opacity-90">
                                                    Preview
                                                </a>
                                                <button type="submit"
                                                    @if (!$isMucOpen) disabled @endif
                                                    class="px-5 text-lg text-white bg-amber-400
                                                        border border-[#9195A4]
                                                        border-l-0 rounded-r-2xl
                                                        -ml-px hover:opacity-90
                                                        disabled:opacity-50 disabled:cursor-not-allowed">
                                                    Ubah
                                                </button>
                                            @else
                                                <button type="submit"
                                                    @if (!$isMucOpen) disabled @endif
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

                handleSubmit('informasi_muc', 'submitMuc');
                handleSubmit('addMemberForm_muc', 'submitMemberMuc');

                document.querySelectorAll('form[id^="updateMemberForm_muc"]').forEach(form => {
                    const memberId = form.id.replace('updateMemberForm_muc', '');
                    handleSubmit(form.id, 'updateMemberMuc_' + memberId);
                });

                document.addEventListener('DOMContentLoaded', () => {
                    const container = document.querySelector('#content > div');
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });

                const mucToggle = document.getElementById('mucToggle');
                const mucContent = document.getElementById('mucContent');
                const mucArrow = document.getElementById('mucArrow');

                mucToggle.addEventListener('click', () => {
                    mucContent.classList.toggle('hidden');
                    mucArrow.classList.toggle('rotate-180');
                });

                const mucSlides = document.getElementById('mucSlides');
                const mucPrevBtn = document.getElementById('mucPrevBtn');
                const mucNextBtn = document.getElementById('mucNextBtn');
                const mucTotalSlides = mucSlides.children.length;

                let mucCurrentIndex = mucTotalSlides - 1;

                function mucUpdateSlide() {
                    mucSlides.style.transform = `translateX(-${mucCurrentIndex * 100}%)`;
                }

                mucUpdateSlide();

                if (mucPrevBtn) {
                    mucPrevBtn.addEventListener('click', () => {
                        mucCurrentIndex = (mucCurrentIndex - 1 + mucTotalSlides) % mucTotalSlides;
                        mucUpdateSlide();
                    });
                }

                if (mucNextBtn) {
                    mucNextBtn.addEventListener('click', () => {
                        mucCurrentIndex = (mucCurrentIndex + 1) % mucTotalSlides;
                        mucUpdateSlide();
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    const activeStep = document.getElementById('activeStepMuc');
                    const container = document.getElementById('timelineContainerMuc');

                    if (!activeStep || !container) return;

                    const stepRect = activeStep.getBoundingClientRect();
                    const containerRect = container.getBoundingClientRect();

                    const stepCenter =
                        stepRect.left - containerRect.left + stepRect.width / 2;

                    const containerCenter = container.clientWidth / 2;

                    container.scrollLeft += stepCenter - containerCenter;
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

        handleSubmit('pendaftaran', 'submitBtn');

        const checkbox = document.getElementById('agree');
        const submitBtn = document.getElementById('submitBtn');
        if (checkbox && submitBtn) {
            checkbox.addEventListener('change', () => {
                submitBtn.disabled = !checkbox.checked;
            });
        }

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

    <style>
        .rich-content ul {
            list-style-type: disc;
            padding-left: 1.25rem;
        }

        .rich-content ol {
            list-style-type: decimal;
            padding-left: 1.25rem;
        }

        .rich-content li {
            margin-bottom: 0.25rem;
        }
    </style>
@endsection

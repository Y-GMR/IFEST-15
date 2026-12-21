@extends('layouts.main')

@if (request()->routeIs('admin.wdc'))
    @section('title', 'WDC')
@endif
@if (request()->routeIs('admin.ctf'))
    @section('title', 'CTF')
@endif

@section('content')
    @include('partials.nav-admin')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

    @if (request()->routeIs('admin.wdc'))
        <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
            <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">WDC</h1>
            <div class="flex gap-2 mb-5">
                <div x-data="{ openCreate: false, openHistory: false }" class="w-full">
                    <div class="md:flex w-full items-center">
                        <div class="flex gap-2">
                            <button @click="openCreate = true"
                                class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
                             transition bg-yellow-100 text-yellow-800 border-yellow-500 hover:bg-yellow-200">
                                Buat Pengumuman
                            </button>

                            <button @click="openHistory = true"
                                class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
                             transition bg-purple-100 text-purple-800 border-purple-500 hover:bg-purple-200">
                                Riwayat Pengumuman
                            </button>
                        </div>

                        <div class="ml-auto mt-2 md:mt-0">
                            <a href="{{ route('admin.wdc.export') }}"
                                class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
            transition bg-green-100 text-green-800 border-green-500 hover:bg-green-200">
                                Generate .xlsx
                            </a>
                        </div>
                    </div>

                    <div x-show="openCreate" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                        <div @click.away="openCreate = false"
                            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">

                            <button @click="openCreate = false"
                                class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">✕</button>

                            <h2 class="text-2xl font-jersey mb-5 text-center text-[#1B211A]">Buat Pengumuman</h2>

                            <form method="POST" action="{{ route('admin.announcement.create') }}" id="announcement_form">
                                @csrf
                                <input type="hidden" name="type" value="wdc">

                                <div class="flex flex-col font-jersey text-[#1B211A]">
                                    <label class="text-lg mb-2">Isi Pengumuman *</label>
                                    <div id="quill-toolbar">
                                        <span class="ql-formats">
                                            <button class="ql-bold"></button>
                                            <button class="ql-italic"></button>
                                            <button class="ql-underline"></button>
                                        </span>

                                        <span class="ql-formats">
                                            <button class="ql-list" value="ordered"></button>
                                            <button class="ql-list" value="bullet"></button>
                                        </span>

                                        <span class="ql-formats">
                                            <button class="ql-link"></button>
                                        </span>
                                    </div>

                                    <div id="quill-editor" class="bg-white rounded-b-2xl border border-t-0 border-[#9195A4]"
                                        style="min-height:120px"></div>

                                    <input type="hidden" name="content" id="content">

                                    <button id="submitAnnouncement" type="submit"
                                        class="disabled:opacity-40 disabled:cursor-not-allowed text-[#1B211A] mt-7 hover:text-white font-jersey text-xl p-2 lg:p-3 flex items-center justify-center rounded-2xl bg-[#FFB700] hover:opacity-90 transition">
                                        <span class="btn-text">Kirim</span>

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
                    </div>

                    <!-- MODAL: Riwayat Pengumuman team -->
                    <div x-show="openHistory" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                        <div @click.away="openHistory = false"
                            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">

                            <button @click="openHistory = false"
                                class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
            hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">✕</button>

                            <h2 class="text-2xl font-jersey mb-5 text-center text-[#1B211A]">Riwayat Pengumuman</h2>

                            <div class="space-y-4 max-h-96 overflow-y-auto">
                                @foreach ($announcements as $announcement)
                                    <div
                                        class="relative min-w-full p-5 rounded-lg bg-purple-100 border border-l-8 border-purple-500 shadow">

                                        <div class="flex justify-between mb-2 items-start">
                                            <h4 class="font-jersey text-lg text-[#1B211A]">
                                                {{ $announcement->created_at->format('d M Y') }}
                                            </h4>
                                            <form action="{{ route('admin.announcement.destroy', $announcement->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
        transition bg-red-100 text-red-800 border-red-500 hover:bg-red-200">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <div class="rich-content text-[#1B211A] text-sm break-words">
                                            {!! $announcement->content !!}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div x-data="{
                menuOpen: false,
                menuX: 0,
                menuY: 0,
                currentId: null,
                confirmDelete: false,
                openMenu(event, id) {
                    this.menuX = event.clientX;
                    this.menuY = event.clientY;
                    this.menuOpen = true;
                    this.currentId = id;
                },
                closeMenu() {
                    this.menuOpen = false;
                    this.currentId = null;
                },
                showDeleteConfirm() {
                    this.menuOpen = false;
                    this.confirmDelete = true;
                },
                cancelDelete() {
                    this.confirmDelete = false;
                    this.currentId = null;
                },
                executeDelete() {
                    if (this.currentId) {
                        document.getElementById('delete-form-' + this.currentId).submit();
                    }
                }
            }" @click.away="closeMenu()"
                class="overflow-x-auto bg-white rounded-lg shadow-lg overflow-y-auto relative">
                <table class="border-collapse table-auto w-full text-sm text-left">
                    <thead class="bg-[#FFB700] text-white">
                        <tr class="font-jersey text-lg">
                            <th class="p-3 font-medium text-left">Nama</th>
                            <th class="p-3 font-medium text-left">Telepon</th>
                            <th class="p-3 font-medium text-left">Institusi</th>
                            <th class="p-3 font-medium text-left">KTM</th>
                            <th class="p-3 font-medium text-left">Payment</th>
                            <th class="p-3 font-medium text-left">Approval</th>
                            <th class="p-3 font-medium text-left">Follow, Story, Twibbon</th>
                            <th class="p-3 font-medium text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($teams as $index => $team)
                            <tr class="bg-amber-50">
                                <td colspan="8" class="p-3 font-semibold text-[#1B211A] text-base">
                                    [{{ $index + 1 }}] {{ $team->name ?? '-' }}

                                    @if (!empty($team->link_proj))
                                        |
                                        <a href="{{ $team->link_proj }}" target="_blank"
                                            class="hover:underline text-sm text-blue-500">
                                            Link Proyek
                                        </a>
                                    @endif

                                    @if (!empty($team->link_deploy))
                                        |
                                        <a href="{{ $team->link_deploy }}" target="_blank"
                                            class="hover:underline text-sm text-blue-500">
                                            Link Deploy
                                        </a>
                                    @endif
                                </td>
                            </tr>

                            @php
                                $memberCount = $team->members->count();
                                $fileClass =
                                    'font-jersey inline-block px-3 py-1 rounded-lg border border-l-4 transition';
                            @endphp

                            @foreach ($team->members as $memberIndex => $member)
                                <tr data-team-id="{{ $team->id }}"
                                    @if ($memberIndex === 0) @contextmenu.prevent="openMenu($event, {{ $team->id }})" @endif
                                    class="team-row-{{ $team->id }} transition-colors {{ $loop->parent->even ? 'bg-gray-50' : '' }}">

                                    <td class="p-3 max-w-48">
                                        <span class="text-sm">{{ $member->name ?? '-' }}</span>
                                    </td>

                                    <td class="p-3">
                                        <span class="text-sm">{{ $member->phone ?? '-' }}</span>
                                    </td>

                                    @if ($memberIndex === 0)
                                        <td class="p-3 break-words whitespace-normal max-w-80"
                                            rowspan="{{ $memberCount }}">

                                            <div x-data="{
                                                open: false,
                                                positionTooltip() {
                                                    const trigger = this.$refs.trigger;
                                                    const tooltip = this.$refs.tooltip;
                                                    const rect = trigger.getBoundingClientRect();
                                                    tooltip.style.top = (rect.top - tooltip.offsetHeight - 12) + 'px';
                                                    tooltip.style.left = (rect.right - tooltip.offsetWidth) + 'px';

                                                    if (parseInt(tooltip.style.top) < 0) {
                                                        tooltip.style.top = (rect.bottom + 12) + 'px';
                                                    }
                                                }
                                            }" class="relative inline-block">

                                                <span x-ref="trigger"
                                                    @mouseenter="open = true; if(open) $nextTick(() => positionTooltip())"
                                                    @mouseleave="open = false" class="cursor-help">
                                                    {{ $team->institution ?? '-' }}
                                                </span>

                                                @if ($team->address)
                                                    <div x-ref="tooltip" x-show="open" x-cloak x-transition
                                                        class="fixed z-[9999] w-64 bg-white border border-gray-300 shadow-xl rounded-lg overflow-hidden pointer-events-none">

                                                        <div class="px-4 py-2.5 border-b border-gray-200">
                                                            <div
                                                                class="flex items-center gap-2 text-[#1B211A] font-jersey text-lg">
                                                                Alamat
                                                            </div>
                                                        </div>

                                                        <div class="p-4 text-sm text-[#1B211A] max-h-48 overflow-y-auto">
                                                            {{ $team->address ?? '-' }}
                                                        </div>

                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        {{-- KTM --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->ktm)
                                                <a href="{{ url('/files/' . basename($team->ktm)) }}" target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Payment --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->payment)
                                                <a href="{{ url('/files/' . basename($team->payment)) }}" target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Approval Letter --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->approval_letter)
                                                <a href="{{ url('/files/' . basename($team->approval_letter)) }}"
                                                    target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Follow Story --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->follow_story_twibbon)
                                                <a href="{{ url('/files/' . basename($team->follow_story_twibbon)) }}"
                                                    target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Status --}}
                                        <td id="team-{{ $team->id }}" class="p-3" rowspan="{{ $memberCount }}">
                                            <div class="flex items-center gap-2">
                                                {{-- Dropdown Status --}}
                                                <form action="{{ route('admin.team.updateStatus', $team->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="inline-block relative">
                                                        <select name="status"
                                                            class="font-jersey block px-3 py-1 pr-8 rounded-lg text-md
                               border border-l-4 cursor-pointer appearance-none focus:outline-none focus:ring-0
                               {{ $team->status === 'verified' ? 'border-green-500 bg-green-100 text-green-800 hover:bg-green-200' : '' }}
                               {{ $team->status === 'pending' ? 'border-orange-500 bg-orange-100 text-orange-800 hover:bg-orange-200' : '' }}
                               {{ $team->status === 'revision' ? 'border-red-500 bg-red-100 text-red-800 hover:bg-red-200' : '' }}"
                                                            onchange="this.form.submit()">
                                                            <option value="verified"
                                                                {{ $team->status === 'verified' ? 'selected' : '' }}>
                                                                Verified
                                                            </option>
                                                            <option value="pending"
                                                                {{ $team->status === 'pending' ? 'selected' : '' }}>Pending
                                                            </option>
                                                            <option value="revision"
                                                                {{ $team->status === 'revision' ? 'selected' : '' }}>
                                                                Revision
                                                            </option>
                                                        </select>

                                                        {{-- Icon panah --}}
                                                        <div
                                                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                            <svg class="w-4 h-4 {{ $team->status === 'verified' ? 'text-green-800' : '' }} {{ $team->status === 'pending' ? 'text-orange-800' : '' }} {{ $team->status === 'revision' ? 'text-red-800' : '' }}"
                                                                fill="none" stroke="currentColor" stroke-width="2"
                                                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 9l-7 7-7-7">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </form>

                                                {{-- Info icon dengan form edit --}}
                                                <div x-data="{
                                                    open: false,
                                                    positionTooltip() {
                                                        const icon = this.$refs.icon;
                                                        const tooltip = this.$refs.tooltip;
                                                        const rect = icon.getBoundingClientRect();
                                                        tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
                                                        tooltip.style.left = (rect.right - tooltip.offsetWidth) + 'px';
                                                    }
                                                }" class="relative">
                                                    <span x-ref="icon"
                                                        @click="open = !open; if(open) $nextTick(() => positionTooltip())"
                                                        class="flex items-center justify-center w-4 h-4 rounded-full border font-jersey text-xs font-bold cursor-pointer
                           {{ $team->status === 'verified' ? 'border-green-500 bg-green-100 text-green-800 hover:bg-green-200' : '' }}
                           {{ $team->status === 'pending' ? 'border-orange-500 bg-orange-100 text-orange-800 hover:bg-orange-200' : '' }}
                           {{ $team->status === 'revision' ? 'border-red-500 bg-red-100 text-red-800 hover:bg-red-200' : '' }}">
                                                        i
                                                    </span>

                                                    {{-- Tooltip dengan form edit --}}
                                                    <div x-ref="tooltip" x-show="open" x-cloak x-transition
                                                        @click.outside="open = false"
                                                        class="fixed w-64 bg-white border text-[#1B211A] text-sm rounded-lg p-3 shadow-xl
                           @if ($team->status === 'pending') border-orange-500 bg-orange-100
                           @elseif($team->status === 'verified') border-green-500 bg-green-100
                           @elseif($team->status === 'revision') border-red-500 bg-red-100
                           @else border-gray-500 bg-gray-100 @endif"
                                                        style="z-index: 9999;">

                                                        <span class="font-semibold">Catatan Admin</span>
                                                        <hr
                                                            class="my-1 mb-3
                           @if ($team->status === 'pending') border-orange-500
                           @elseif($team->status === 'verified') border-green-500
                           @elseif($team->status === 'revision') border-red-500
                           @else border-gray-500 @endif">

                                                        <form
                                                            action="{{ route('admin.team.updateStatusNote', $team->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <textarea name="status_note" rows="5" required
                                                                class="w-full p-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2"
                                                                placeholder="Tulis catatan...">{{ $team->status_note }}</textarea>

                                                            <div class="flex gap-2">
                                                                <button type="submit"
                                                                    class="flex-1 bg-blue-500 text-white text-xs py-1.5 px-3 rounded-lg hover:bg-blue-600 transition">
                                                                    Simpan
                                                                </button>
                                                                <button type="button" @click="open = false"
                                                                    class="flex-1 bg-gray-300 text-gray-700 text-xs py-1.5 px-3 rounded-lg hover:bg-gray-400 transition">
                                                                    Batal
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach

                            {{-- Hidden Delete Form --}}
                            <form id="delete-form-{{ $team->id }}" action="/admin/team/{{ $team->id }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        @empty
                            <tr>
                                <td colspan="9" class="p-3 text-lg text-center text-gray-500 font-jersey">
                                    Belum ada yang mendaftar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div x-show="menuOpen" x-cloak :style="`position: fixed; top: ${menuY}px; left: ${menuX}px;`"
                    class="bg-white border border-gray-300 shadow-xl rounded-lg w-44 z-[9999] overflow-hidden">

                    <a :href="`/admin/team/edit/${currentId}`"
                        class="flex items-center gap-2 px-4 py-2.5 hover:bg-blue-50 transition text-[#1B211A] font-jersey">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </a>

                    <hr class="border-gray-200">

                    <button @click="showDeleteConfirm()" type="button"
                        class="flex items-center gap-2 w-full text-left px-4 py-2.5 hover:bg-red-50 transition text-[#1B211A] font-jersey">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus
                    </button>
                </div>

                <div x-show="confirmDelete" x-cloak
                    class="fixed inset-0 z-[10000] flex items-center justify-center p-5 bg-black bg-opacity-50">
                    <div @click.away="cancelDelete()" class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">

                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <button @click="cancelDelete()"
                            class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">✕</button>

                        <h2 class="text-2xl font-jersey mb-3 text-center text-[#1B211A]">Konfirmasi Hapus</h2>
                        <p class="text-center text-gray-600 mb-6">Apakah Anda yakin ingin menghapus data ini? Tindakan ini
                            tidak dapat dibatalkan.</p>

                        <div class="flex gap-3">
                            <button @click="cancelDelete()" type="button"
                                class="flex-1 font-jersey text-lg py-2.5 rounded-lg border-2 border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                                Batal
                            </button>
                            <button @click="executeDelete()" type="button"
                                class="flex-1 font-jersey text-lg py-2.5 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    @endif

    @if (request()->routeIs('admin.ctf'))
        <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
            <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">CTF</h1>
            <div class="flex gap-2 mb-5">
                <div x-data="{ openCreate: false, openHistory: false }" class="w-full">
                    <div class="md:flex w-full items-center">
                        <div class="flex gap-2">
                            <button @click="openCreate = true"
                                class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
                             transition bg-yellow-100 text-yellow-800 border-yellow-500 hover:bg-yellow-200">
                                Buat Pengumuman
                            </button>

                            <button @click="openHistory = true"
                                class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
                             transition bg-purple-100 text-purple-800 border-purple-500 hover:bg-purple-200">
                                Riwayat Pengumuman
                            </button>
                        </div>

                        <div class="ml-auto mt-2 md:mt-0">
                            <a href="{{ route('admin.ctf.export') }}"
                                class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
            transition bg-green-100 text-green-800 border-green-500 hover:bg-green-200">
                                Generate .xlsx
                            </a>
                        </div>
                    </div>

                    <div x-show="openCreate" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                        <div @click.away="openCreate = false"
                            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">

                            <button @click="openCreate = false"
                                class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">✕</button>

                            <h2 class="text-2xl font-jersey mb-5 text-center text-[#1B211A]">Buat Pengumuman</h2>

                            <form method="POST" action="{{ route('admin.announcement.create') }}"
                                id="announcement_form">
                                @csrf
                                <input type="hidden" name="type" value="ctf">

                                <div class="flex flex-col font-jersey text-[#1B211A]">
                                    <label class="text-lg mb-2">Isi Pengumuman *</label>
                                    <div id="quill-toolbar">
                                        <span class="ql-formats">
                                            <button class="ql-bold"></button>
                                            <button class="ql-italic"></button>
                                            <button class="ql-underline"></button>
                                        </span>

                                        <span class="ql-formats">
                                            <button class="ql-list" value="ordered"></button>
                                            <button class="ql-list" value="bullet"></button>
                                        </span>

                                        <span class="ql-formats">
                                            <button class="ql-link"></button>
                                        </span>
                                    </div>

                                    <div id="quill-editor"
                                        class="bg-white rounded-b-2xl border border-t-0 border-[#9195A4]"
                                        style="min-height:120px"></div>

                                    <input type="hidden" name="content" id="content">

                                    <button id="submitAnnouncement" type="submit"
                                        class="disabled:opacity-40 disabled:cursor-not-allowed text-[#1B211A] mt-7 hover:text-white font-jersey text-xl p-2 lg:p-3 flex items-center justify-center rounded-2xl bg-[#FFB700] hover:opacity-90 transition">
                                        <span class="btn-text">Kirim</span>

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
                    </div>

                    <!-- MODAL: Riwayat Pengumuman team -->
                    <div x-show="openHistory" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black bg-opacity-50">

                        <div @click.away="openHistory = false"
                            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">

                            <button @click="openHistory = false"
                                class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
            hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">✕</button>

                            <h2 class="text-2xl font-jersey mb-5 text-center text-[#1B211A]">Riwayat Pengumuman</h2>

                            <div class="space-y-4 max-h-96 overflow-y-auto">
                                @foreach ($announcements as $announcement)
                                    <div
                                        class="relative min-w-full p-5 rounded-lg bg-purple-100 border border-l-8 border-purple-500 shadow">

                                        <div class="flex justify-between mb-2 items-start">
                                            <h4 class="font-jersey text-lg text-[#1B211A]">
                                                {{ $announcement->created_at->format('d M Y') }}
                                            </h4>
                                            <form action="{{ route('admin.announcement.destroy', $announcement->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
        transition bg-red-100 text-red-800 border-red-500 hover:bg-red-200">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <div class="rich-content text-[#1B211A] text-sm break-words">
                                            {!! $announcement->content !!}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div x-data="{
                menuOpen: false,
                menuX: 0,
                menuY: 0,
                currentId: null,
                confirmDelete: false,
                openMenu(event, id) {
                    this.menuX = event.clientX;
                    this.menuY = event.clientY;
                    this.menuOpen = true;
                    this.currentId = id;
                },
                closeMenu() {
                    this.menuOpen = false;
                    this.currentId = null;
                },
                showDeleteConfirm() {
                    this.menuOpen = false;
                    this.confirmDelete = true;
                },
                cancelDelete() {
                    this.confirmDelete = false;
                    this.currentId = null;
                },
                executeDelete() {
                    if (this.currentId) {
                        document.getElementById('delete-form-' + this.currentId).submit();
                    }
                }
            }" @click.away="closeMenu()"
                class="overflow-x-auto bg-white rounded-lg shadow-lg overflow-y-auto relative">
                <table class="border-collapse table-auto w-full text-sm text-left">
                    <thead class="bg-[#FFB700] text-white">
                        <tr class="font-jersey text-lg">
                            <th class="p-3 font-medium text-left">Nama</th>
                            <th class="p-3 font-medium text-left">Telepon</th>
                            <th class="p-3 font-medium text-left">Institusi</th>
                            <th class="p-3 font-medium text-left">KTM</th>
                            <th class="p-3 font-medium text-left">Payment</th>
                            <th class="p-3 font-medium text-left">Approval</th>
                            <th class="p-3 font-medium text-left">Follow, Story, Twibbon</th>
                            <th class="p-3 font-medium text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($teams as $index => $team)
                            <tr class="bg-amber-50">
                                <td colspan="8" class="p-3 font-semibold text-[#1B211A] text-base">
                                    [{{ $index + 1 }}]

                                    <span x-data="{
                                        open: false,
                                        positionTooltip() {
                                            const trigger = this.$refs.trigger;
                                            const tooltip = this.$refs.tooltip;
                                            const rect = trigger.getBoundingClientRect();
                                            tooltip.style.top = (rect.top - tooltip.offsetHeight - 12) + 'px';
                                            tooltip.style.left = (rect.left) + 'px';

                                            // Cek jika keluar dari viewport atas
                                            if (parseInt(tooltip.style.top) < 0) {
                                                tooltip.style.top = (rect.bottom + 12) + 'px';
                                            }

                                            // Cek jika keluar dari viewport kanan
                                            const tooltipRect = tooltip.getBoundingClientRect();
                                            if (tooltipRect.right > window.innerWidth) {
                                                tooltip.style.left = (rect.right - tooltip.offsetWidth) + 'px';
                                            }
                                        }
                                    }" class="relative inline-block">

                                        <span x-ref="trigger"
                                            @mouseenter="open = true; if(open) $nextTick(() => positionTooltip())"
                                            @mouseleave="open = false" class="cursor-help transition">
                                            {{ $team->name ?? '-' }}
                                        </span>

                                        @if ($team->teacher_name)
                                            {{-- Tooltip dengan fixed positioning --}}
                                            <div x-ref="tooltip" x-show="open" x-cloak x-transition
                                                class="fixed z-[9999] w-64 bg-white border border-gray-300 shadow-xl rounded-lg overflow-hidden pointer-events-none">

                                                <div class="px-4 py-2.5 border-b border-gray-200">
                                                    <div
                                                        class="flex items-center gap-2 text-[#1B211A] font-jersey text-lg">
                                                        Guru Pendamping
                                                    </div>
                                                </div>

                                                <div class="p-4 text-sm text-[#1B211A]">
                                                    <span class="font-semibold">{{ $team->teacher_name }}</span>
                                                    @if ($team->teacher_phone)
                                                        <span class="text-gray-600"> ({{ $team->teacher_phone }})</span>
                                                    @endif
                                                </div>

                                            </div>
                                        @endif
                                    </span>

                                    @if (!empty($team->link_proj))
                                        |
                                        <a href="{{ url('/files/' . basename($team->link_proj)) }}" target="_blank"
                                            class="hover:underline text-sm text-blue-500">
                                            Link Proyek
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @php
                                $memberCount = $team->members->count();
                                $fileClass =
                                    'font-jersey inline-block px-3 py-1 rounded-lg border border-l-4 transition';
                            @endphp

                            @foreach ($team->members as $memberIndex => $member)
                                <tr data-team-id="{{ $team->id }}"
                                    @if ($memberIndex === 0) @contextmenu.prevent="openMenu($event, {{ $team->id }})" @endif
                                    class="team-row-{{ $team->id }} transition-colors {{ $loop->parent->even ? 'bg-gray-50' : '' }}">

                                    <td class="p-3 max-w-48">
                                        <span class="text-sm">{{ $member->name ?? '-' }}</span>
                                    </td>

                                    <td class="p-3">
                                        <span class="text-sm">{{ $member->phone ?? '-' }}</span>
                                    </td>

                                    @if ($memberIndex === 0)
                                        <td class="p-3 break-words whitespace-normal max-w-80"
                                            rowspan="{{ $memberCount }}">

                                            <div x-data="{
                                                open: false,
                                                positionTooltip() {
                                                    const trigger = this.$refs.trigger;
                                                    const tooltip = this.$refs.tooltip;
                                                    const rect = trigger.getBoundingClientRect();
                                                    tooltip.style.top = (rect.top - tooltip.offsetHeight - 12) + 'px';
                                                    tooltip.style.left = (rect.right - tooltip.offsetWidth) + 'px';

                                                    if (parseInt(tooltip.style.top) < 0) {
                                                        tooltip.style.top = (rect.bottom + 12) + 'px';
                                                    }
                                                }
                                            }" class="relative inline-block">

                                                <span x-ref="trigger"
                                                    @mouseenter="open = true; if(open) $nextTick(() => positionTooltip())"
                                                    @mouseleave="open = false" class="cursor-help">
                                                    {{ $team->institution ?? '-' }}
                                                </span>

                                                @if ($team->address)
                                                    <div x-ref="tooltip" x-show="open" x-cloak x-transition
                                                        class="fixed z-[9999] w-64 bg-white border border-gray-300 shadow-xl rounded-lg overflow-hidden pointer-events-none">

                                                        <div class="px-4 py-2.5 border-b border-gray-200">
                                                            <div
                                                                class="flex items-center gap-2 text-[#1B211A] font-jersey text-lg">
                                                                Alamat
                                                            </div>
                                                        </div>

                                                        <div class="p-4 text-sm text-[#1B211A] max-h-48 overflow-y-auto">
                                                            {{ $team->address ?? '-' }}
                                                        </div>

                                                    </div>
                                                @endif
                                            </div>
                                        </td>

                                        {{-- Student Card --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->student_card)
                                                <a href="{{ url('/files/' . basename($team->student_card)) }}"
                                                    target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Payment --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->payment)
                                                <a href="{{ url('/files/' . basename($team->payment)) }}" target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Approval Letter --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->approval_letter)
                                                <a href="{{ url('/files/' . basename($team->approval_letter)) }}"
                                                    target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Follow Story --}}
                                        <td class="p-3" rowspan="{{ $memberCount }}">
                                            @if ($team->follow_story_twibbon)
                                                <a href="{{ url('/files/' . basename($team->follow_story_twibbon)) }}"
                                                    target="_blank"
                                                    class="{{ $fileClass }} bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200">
                                                    Preview
                                                </a>
                                            @else
                                                <span class="{{ $fileClass }} bg-red-100 text-red-600 border-red-500">
                                                    Empty
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Status --}}
                                        <td id="team-{{ $team->id }}" class="p-3" rowspan="{{ $memberCount }}">
                                            <div class="flex items-center gap-2">
                                                {{-- Dropdown Status --}}
                                                <form action="{{ route('admin.team.updateStatus', $team->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="inline-block relative">
                                                        <select name="status"
                                                            class="font-jersey block px-3 py-1 pr-8 rounded-lg text-md
                               border border-l-4 cursor-pointer appearance-none focus:outline-none focus:ring-0
                               {{ $team->status === 'verified' ? 'border-green-500 bg-green-100 text-green-800 hover:bg-green-200' : '' }}
                               {{ $team->status === 'pending' ? 'border-orange-500 bg-orange-100 text-orange-800 hover:bg-orange-200' : '' }}
                               {{ $team->status === 'revision' ? 'border-red-500 bg-red-100 text-red-800 hover:bg-red-200' : '' }}"
                                                            onchange="this.form.submit()">
                                                            <option value="verified"
                                                                {{ $team->status === 'verified' ? 'selected' : '' }}>
                                                                Verified
                                                            </option>
                                                            <option value="pending"
                                                                {{ $team->status === 'pending' ? 'selected' : '' }}>Pending
                                                            </option>
                                                            <option value="revision"
                                                                {{ $team->status === 'revision' ? 'selected' : '' }}>
                                                                Revision
                                                            </option>
                                                        </select>

                                                        {{-- Icon panah --}}
                                                        <div
                                                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                            <svg class="w-4 h-4 {{ $team->status === 'verified' ? 'text-green-800' : '' }} {{ $team->status === 'pending' ? 'text-orange-800' : '' }} {{ $team->status === 'revision' ? 'text-red-800' : '' }}"
                                                                fill="none" stroke="currentColor" stroke-width="2"
                                                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 9l-7 7-7-7">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </form>

                                                {{-- Info icon dengan form edit --}}
                                                <div x-data="{
                                                    open: false,
                                                    positionTooltip() {
                                                        const icon = this.$refs.icon;
                                                        const tooltip = this.$refs.tooltip;
                                                        const rect = icon.getBoundingClientRect();
                                                        tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
                                                        tooltip.style.left = (rect.right - tooltip.offsetWidth) + 'px';
                                                    }
                                                }" class="relative">
                                                    <span x-ref="icon"
                                                        @click="open = !open; if(open) $nextTick(() => positionTooltip())"
                                                        class="flex items-center justify-center w-4 h-4 rounded-full border font-jersey text-xs font-bold cursor-pointer
                           {{ $team->status === 'verified' ? 'border-green-500 bg-green-100 text-green-800 hover:bg-green-200' : '' }}
                           {{ $team->status === 'pending' ? 'border-orange-500 bg-orange-100 text-orange-800 hover:bg-orange-200' : '' }}
                           {{ $team->status === 'revision' ? 'border-red-500 bg-red-100 text-red-800 hover:bg-red-200' : '' }}">
                                                        i
                                                    </span>

                                                    {{-- Tooltip dengan form edit --}}
                                                    <div x-ref="tooltip" x-show="open" x-cloak x-transition
                                                        @click.outside="open = false"
                                                        class="fixed w-64 bg-white border text-[#1B211A] text-sm rounded-lg p-3 shadow-xl
                           @if ($team->status === 'pending') border-orange-500 bg-orange-100
                           @elseif($team->status === 'verified') border-green-500 bg-green-100
                           @elseif($team->status === 'revision') border-red-500 bg-red-100
                           @else border-gray-500 bg-gray-100 @endif"
                                                        style="z-index: 9999;">

                                                        <span class="font-semibold">Catatan Admin</span>
                                                        <hr
                                                            class="my-1 mb-3
                           @if ($team->status === 'pending') border-orange-500
                           @elseif($team->status === 'verified') border-green-500
                           @elseif($team->status === 'revision') border-red-500
                           @else border-gray-500 @endif">

                                                        <form
                                                            action="{{ route('admin.team.updateStatusNote', $team->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <textarea name="status_note" rows="5" required
                                                                class="w-full p-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2"
                                                                placeholder="Tulis catatan...">{{ $team->status_note }}</textarea>

                                                            <div class="flex gap-2">
                                                                <button type="submit"
                                                                    class="flex-1 bg-blue-500 text-white text-xs py-1.5 px-3 rounded-lg hover:bg-blue-600 transition">
                                                                    Simpan
                                                                </button>
                                                                <button type="button" @click="open = false"
                                                                    class="flex-1 bg-gray-300 text-gray-700 text-xs py-1.5 px-3 rounded-lg hover:bg-gray-400 transition">
                                                                    Batal
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach

                            {{-- Hidden Delete Form --}}
                            <form id="delete-form-{{ $team->id }}" action="/admin/team/{{ $team->id }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        @empty
                            <tr>
                                <td colspan="9" class="p-3 text-lg text-center text-gray-500 font-jersey">
                                    Belum ada yang mendaftar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div x-show="menuOpen" x-cloak :style="`position: fixed; top: ${menuY}px; left: ${menuX}px;`"
                    class="bg-white border border-gray-300 shadow-xl rounded-lg w-44 z-[9999] overflow-hidden">

                    <a :href="`/admin/team/edit/${currentId}`"
                        class="flex items-center gap-2 px-4 py-2.5 hover:bg-blue-50 transition text-[#1B211A] font-jersey">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </a>

                    <hr class="border-gray-200">

                    <button @click="showDeleteConfirm()" type="button"
                        class="flex items-center gap-2 w-full text-left px-4 py-2.5 hover:bg-red-50 transition text-[#1B211A] font-jersey">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus
                    </button>
                </div>

                <div x-show="confirmDelete" x-cloak
                    class="fixed inset-0 z-[10000] flex items-center justify-center p-5 bg-black bg-opacity-50">
                    <div @click.away="cancelDelete()" class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 relative">

                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <button @click="cancelDelete()"
                            class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                hover:border-[#1B211A] rounded-lg flex items-center justify-center transition">✕</button>

                        <h2 class="text-2xl font-jersey mb-3 text-center text-[#1B211A]">Konfirmasi Hapus</h2>
                        <p class="text-center text-gray-600 mb-6">Apakah Anda yakin ingin menghapus data ini? Tindakan ini
                            tidak dapat dibatalkan.</p>

                        <div class="flex gap-3">
                            <button @click="cancelDelete()" type="button"
                                class="flex-1 font-jersey text-lg py-2.5 rounded-lg border-2 border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                                Batal
                            </button>
                            <button @click="executeDelete()" type="button"
                                class="flex-1 font-jersey text-lg py-2.5 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    @endif

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @if (session('scrollTo'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const element = document.getElementById('team-{{ session('scrollTo') }}');
                if (element) {
                    element.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                @foreach ($errors->all() as $error)
                    showToast("{{ $error }}", 'error');
                @endforeach
            });
        </script>
    @endif

    @if ($errors->has('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('error') }}", 'error');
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
        // Handle group hover untuk baris dengan team yang sama
        document.addEventListener('DOMContentLoaded', function() {
            const allRows = document.querySelectorAll('tbody tr[data-team-id]');

            allRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    const teamId = this.getAttribute('data-team-id');
                    const teamRows = document.querySelectorAll(`tr[data-team-id="${teamId}"]`);
                    teamRows.forEach(r => r.classList.add('!bg-gray-100'));
                });

                row.addEventListener('mouseleave', function() {
                    const teamId = this.getAttribute('data-team-id');
                    const teamRows = document.querySelectorAll(`tr[data-team-id="${teamId}"]`);
                    teamRows.forEach(r => r.classList.remove('!bg-gray-100'));
                });
            });
        });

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

        handleSubmit('announcement_form', 'submitAnnouncement');

        const Link = Quill.import('formats/link');

        class CustomLink extends Link {
            static create(value) {
                const node = super.create(value);

                node.setAttribute('href', value);
                node.classList.add('text-blue-600', 'italic');
                node.setAttribute('target', '_blank');
                node.setAttribute('rel', 'noopener noreferrer');

                return node;
            }
        }

        Quill.register(CustomLink, true);

        const quill = new Quill('#quill-editor', {
            theme: 'snow',
            placeholder: 'Tulis pengumuman di sini...',
            modules: {
                toolbar: '#quill-toolbar'
            }
        });

        quill.clipboard.addMatcher('A', function(node, delta) {
            delta.ops.forEach(op => {
                if (op.attributes) {
                    op.attributes.link = node.getAttribute('href');
                }
            });

            node.classList.add('text-blue-600', 'italic');

            return delta;
        });

        document.getElementById('announcement_form')
            .addEventListener('submit', function(e) {
                const text = quill.getText().trim();

                if (text.length === 0) {
                    e.preventDefault();
                    showToast('Isi pengumuman tidak boleh kosong', 'error');
                    return;
                }

                document.getElementById('content').value = quill.root.innerHTML;
            });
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

@extends('layouts.main')

@section('title', 'Overview')

@section('content')
    @include('partials.nav-admin')
    <section class="bg-white pt-20 max-w-7xl mx-auto px-6 py-6 pb-16">
        <h1 class="font-jersey text-[#1B211A] text-5xl mb-5">Merch</h1>
        <div class="flex gap-2 mb-5">
            <div x-data="{ openCreate: false }" class="w-full">
                <div class="md:flex w-full items-center">
                    <button @click="openCreate = true"
                        class="font-jersey inline-flex items-center gap-2 px-3 py-1 rounded-lg border border-l-4
                             transition bg-green-100 text-green-800 border-green-500 hover:bg-green-200">
                        Tambah Produk
                    </button>
                </div>

                <div x-show="openCreate" x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center p-5 bg-black text-[#1B211A] bg-opacity-50">

                    <div @click.away="openCreate = false"
                        class="bg-white rounded-2xl shadow-lg w-full max-w-2xl p-8 relative max-h-[90vh] overflow-y-auto">

                        <button @click="openCreate = false"
                            class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
                hover:border-[#1B211A] rounded-lg flex items-center justify-center transition z-10 bg-white">✕</button>

                        <h2 class="text-2xl font-jersey mb-5 text-center text-[#1B211A]">Tambah Produk</h2>

                        <form method="POST" action="{{ route('admin.merch.store') }}" enctype="multipart/form-data"
                            id="merch_form">
                            @csrf

                            <div class="flex flex-col font-jersey text-[#1B211A] gap-5">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="flex flex-col">
                                        <label class="text-lg mb-2">Nama *</label>
                                        <input type="text" name="name" required value="{{ old('name') }}"
                                            placeholder="Masukkan nama produk"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                           focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>

                                    <div class="flex flex-col">
                                        <label class="text-lg mb-2">Harga (Rp) *</label>
                                        <input type="number" name="price" required value="{{ old('price') }}"
                                            placeholder="Masukkan harga produk"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                           focus:outline-none focus:ring-2 focus:ring-black">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="flex flex-col">
                                        <label class="text-lg mb-2">Deskripsi *</label>
                                        <textarea name="description" rows="4" required placeholder="Deskripsi singkat produk"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                           focus:outline-none focus:ring-2 focus:ring-black">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="flex flex-col">
                                        <label class="text-lg mb-2">Gambar *</label>
                                        <input type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                            class="p-3 rounded-2xl border border-[#9195A4] bg-transparent">
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <label class="text-lg mb-2">Link Pembelian *</label>
                                    <input type="url" required name="link" value="{{ old('link') }}"
                                        placeholder="Masukkan link penjualan produk"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                       focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <button id="submitMerch" type="submit"
                                    class="disabled:opacity-40 disabled:cursor-not-allowed
                   text-[#1B211A] mt-2 hover:text-white font-jersey text-xl
                   p-3 flex items-center justify-center rounded-2xl
                   bg-[#FFB700] hover:opacity-90 transition">

                                    <span class="btn-text">Tambah</span>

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
            </div>
        </div>
        <div x-data="{
            menuOpen: false,
            menuX: 0,
            menuY: 0,
            currentId: null,
            confirmDelete: false,
            openEdit: false,
            editData: {},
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
            },
            showEditModal(merch) {
                this.menuOpen = false;
                this.editData = merch;
                this.openEdit = true;
            }
        }" @click.away="closeMenu()"
            class="overflow-x-auto bg-white rounded-lg shadow-lg overflow-y-auto relative">
            <table class="border-collapse table-auto w-full text-sm text-left">
                <thead class="bg-[#FFB700] text-white">
                    <tr class="font-jersey text-lg">
                        <th class="p-3 font-medium">#</th>
                        <th class="p-3 font-medium">Nama</th>
                        <th class="p-3 font-medium">Harga</th>
                        <th class="p-3 font-medium">Gambar</th>
                        <th class="p-3 font-medium">Link</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($merchs as $index => $merch)
                        <tr @contextmenu.prevent="openMenu($event, {{ $merch->id }})" data-merch-id="{{ $merch->id }}"
                            data-merch-name="{{ $merch->name }}" data-merch-price="{{ $merch->price }}"
                            data-merch-description="{{ $merch->description }}" data-merch-link="{{ $merch->link }}"
                            data-merch-image="{{ $merch->image ? asset('storage/' . $merch->image) : '' }}"
                            class="hover:bg-gray-100 {{ $loop->even ? 'bg-gray-50' : '' }}">
                            <td class="p-3">
                                [{{ $index + 1 }}]
                            </td>

                            <td class="p-3 max-w-52">
                                <span class="font-semibold text-[#1B211A]">
                                    {{ $merch->name }}
                                </span>
                            </td>

                            <td class="p-3 min-w-32">
                                Rp {{ number_format($merch->price, 0, ',', '.') }}
                            </td>

                            <td class="p-3">
                                @if ($merch->image)
                                    <a href="{{ asset('storage/' . $merch->image) }}" target="_blank"
                                        class="font-jersey inline-block px-3 py-1 rounded-lg border border-l-4
                                   bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200 transition">
                                        Preview
                                    </a>
                                @else
                                    <span
                                        class="font-jersey inline-block px-3 py-1 rounded-lg border border-l-4
                                   bg-red-100 text-red-600 border-red-500">
                                        Empty
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">
                                @if ($merch->link)
                                    <a href="{{ $merch->link }}" target="_blank"
                                        class="font-jersey inline-block px-3 py-1 rounded-lg border border-l-4
                                   bg-purple-100 text-purple-800 border-purple-500 hover:bg-purple-200 transition">
                                        Kunjungi
                                    </a>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>

                        </tr>

                        <form id="delete-form-{{ $merch->id }}" action="/admin/merch/{{ $merch->id }}"
                            method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @empty
                        <tr>
                            <td colspan="5" class="p-3 text-center text-gray-500 font-jersey text-lg">
                                Belum ada produk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Context Menu --}}
            <div x-show="menuOpen" x-cloak :style="`position: fixed; top: ${menuY}px; left: ${menuX}px;`"
                class="bg-white border border-gray-300 shadow-xl rounded-lg w-44 z-[9999] overflow-hidden">

                <button
                    @click="
                    const row = document.querySelector(`tr[data-merch-id='${currentId}']`);
                    showEditModal({
                        id: currentId,
                        name: row.dataset.merchName,
                        price: row.dataset.merchPrice,
                        description: row.dataset.merchDescription,
                        link: row.dataset.merchLink,
                        image: row.dataset.merchImage
                    })
                "
                    type="button"
                    class="flex items-center gap-2 w-full text-left px-4 py-2.5 hover:bg-blue-50 transition text-[#1B211A] font-jersey">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </button>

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

            {{-- Modal Edit --}}
            <div x-show="openEdit" x-cloak
                class="fixed inset-0 z-[9999] flex items-center justify-center p-5 bg-black text-[#1B211A] bg-opacity-50">

                <div @click.away="openEdit = false"
                    class="bg-white rounded-2xl shadow-lg w-full max-w-2xl p-8 relative max-h-[90vh] overflow-y-auto">

                    <button @click="openEdit = false"
                        class="absolute top-4 right-4 w-8 h-8 border border-[#9195A4]
            hover:border-[#1B211A] rounded-lg flex items-center justify-center transition z-10 bg-white">✕</button>

                    <h2 class="text-2xl font-jersey mb-5 text-center text-[#1B211A]">Edit Produk</h2>

                    <form method="POST" :action="`/admin/merch/${editData.id}`" enctype="multipart/form-data"
                        id="merch_edit_form">
                        @csrf
                        @method('PATCH')

                        <div class="flex flex-col font-jersey text-[#1B211A] gap-5">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col">
                                    <label class="text-lg mb-2">Nama *</label>
                                    <input type="text" name="name" required x-model="editData.name"
                                        placeholder="Masukkan nama produk"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                       focus:outline-none focus:ring-2 focus:ring-black">
                                </div>

                                <div class="flex flex-col">
                                    <label class="text-lg mb-2">Harga (Rp) *</label>
                                    <input type="number" name="price" required x-model="editData.price"
                                        placeholder="Masukkan harga produk"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                       focus:outline-none focus:ring-2 focus:ring-black">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col">
                                    <label class="text-lg mb-2">Deskripsi *</label>
                                    <textarea name="description" rows="4" required x-model="editData.description"
                                        placeholder="Deskripsi singkat produk"
                                        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                       focus:outline-none focus:ring-2 focus:ring-black"></textarea>
                                </div>

                                <div class="flex flex-col">
                                    <div x-show="editData.image" class="flex justify-between">
                                        <label class="text-lg">Gambar (Opsional)</label>
                                        <a :href="editData.image" target="_blank"
                                            class="font-jersey inline-block px-3 py-1 rounded-lg border border-l-4
                                               bg-blue-100 text-blue-800 border-blue-500 hover:bg-blue-200 transition text-sm">
                                            Preview
                                        </a>
                                    </div>
                                    <input type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                        class="p-3 mt-2 rounded-2xl border border-[#9195A4] bg-transparent">
                                </div>
                            </div>

                            <div class="flex flex-col">
                                <label class="text-lg mb-2">Link Pembelian *</label>
                                <input type="url" required name="link" x-model="editData.link"
                                    placeholder="Masukkan link penjualan produk"
                                    class="p-3 rounded-2xl border border-[#9195A4] bg-transparent
                   focus:outline-none focus:ring-2 focus:ring-black">
                            </div>

                            <button id="submitMerchEdit" type="submit"
                                class="disabled:opacity-40 disabled:cursor-not-allowed
               text-[#1B211A] mt-2 hover:text-white font-jersey text-xl
               p-3 flex items-center justify-center rounded-2xl
               bg-[#FFB700] hover:opacity-90 transition">

                                <span class="btn-text">Ubah</span>

                                <svg class="btn-spinner w-6 h-6 hidden animate-spin text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>
                                </svg>
                            </button>

                        </div>
                    </form>

                </div>
            </div>

            {{-- Modal Delete Confirmation --}}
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
                    <p class="text-center text-gray-600 mb-6">Apakah Anda yakin ingin menghapus merch ini? Tindakan ini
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

    @if ($errors->has('name'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('name') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('price'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('price') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('description'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('description') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('image'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('image') }}", 'error');
            });
        </script>
    @endif

    @if ($errors->has('link'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ $errors->first('link') }}", 'error');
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

        handleSubmit('merch_form', 'submitMerch');
        handleSubmit('merch_edit_form', 'submitMerchEdit');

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
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection

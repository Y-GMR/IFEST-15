<div class="flex flex-col font-jersey">
    <span class="text-lg mb-2">Nama Lengkap</span>
    <div class="p-3 rounded-2xl border border-[#9195A4] bg-gray-100">{{ $participant->name }}</div>
</div>
<label class="flex flex-col font-jersey">
    <span class="text-lg mb-2">Tanggal Lahir *</span>
    <input type="date" name="birth_date" required value="{{ $entry?->birth_date }}"
        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:ring-black">
</label>
<label class="flex flex-col font-jersey">
    <span class="text-lg mb-2">No. Telp *</span>
    <input type="tel" name="phone" required maxlength="20" placeholder="Nomor telepon aktif" value="{{ $entry?->phone }}"
        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:ring-black">
</label>
<label class="flex flex-col font-jersey">
    <span class="text-lg mb-2">Asal Sekolah *</span>
    <input type="text" name="institution" required maxlength="255" placeholder="Nama SMA" value="{{ $entry?->institution }}"
        class="p-3 rounded-2xl border border-[#9195A4] bg-transparent focus:ring-black">
</label>
<label class="flex flex-col font-jersey">
    <span class="text-lg mb-2">Kelas *</span>
    <select name="grade" required class="p-3 rounded-2xl border border-[#9195A4] bg-white focus:ring-black">
        <option value="" disabled @selected(!$entry?->grade)>Pilih kelas</option>
        @foreach ([10, 11, 12] as $grade)
            <option value="{{ $grade }}" @selected($entry?->grade == $grade)>{{ $grade }}</option>
        @endforeach
    </select>
    @error('grade') <span class="text-red-500">Pilih kelas 10, 11, atau 12.</span> @enderror
</label>
<fieldset class="font-jersey">
    <legend class="text-lg mb-2">Gender *</legend>
    <div class="flex gap-6 items-center py-3">
        @foreach (['pria' => 'Laki-laki', 'perempuan' => 'Perempuan'] as $value => $label)
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="radio" name="gender" value="{{ $value }}" required @checked($entry?->gender === $value)
                    class="accent-black w-5 h-5">
                {{ $label }}
            </label>
        @endforeach
    </div>
</fieldset>

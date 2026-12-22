@php($jcs = config('ifest.jcs_url'))
@if (filter_var($jcs, FILTER_VALIDATE_URL) && parse_url($jcs, PHP_URL_SCHEME) === 'https')
    <a href="{{ $jcs }}" target="_blank" rel="noopener noreferrer"
        class="inline-block bg-[#FFB700] text-[#030841] text-xl rounded-lg px-5 py-2 hover:opacity-90 transition">
        Buka platform JCS
    </a>
@else
    <p class="text-lg">Tautan platform JCS akan diumumkan di sini.</p>
@endif

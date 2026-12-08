<nav class="w-full bg-[#FFB700] font-jersey fixed shadow-md z-30">
    <div class="max-w-7xl mx-auto px-6 py-3">
        <div class="text-[#000328]">
            <div class="flex gap-8 text-lg">
                <a href="{{ route('dashboard') }}"
                    class="relative transition-colors hover:text-white
                   after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-white after:transition-all
                   {{ request()->routeIs('dashboard') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Dashboard
                </a>

                <a href="{{ route('akun.edit') }}"
                    class="relative transition-colors hover:text-white
                   after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-white after:transition-all
                   {{ request()->routeIs('akun.*') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Akun
                </a>

            </div>
        </div>
    </div>
</nav>

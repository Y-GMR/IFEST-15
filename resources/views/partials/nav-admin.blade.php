<nav class="w-full bg-[#FFB700] font-jersey fixed shadow-md z-30">
    <div class="max-w-7xl mx-auto px-6 py-3">
        <div class="text-[#000328]">
            <div
                class="flex gap-8 text-lg
                       overflow-x-auto whitespace-nowrap
                       scrollbar-hide">

                <a href="{{ route('dashboard') }}"
                    class="relative pb-1 transition-colors hover:text-white
                   after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                   {{ request()->routeIs('dashboard') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.overview') }}"
                    class="relative pb-1 transition-colors hover:text-white
                    after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                    {{ request()->routeIs('admin.overview') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Overview
                </a>

                <a href="{{ route('admin.workshop') }}"
                    class="relative pb-1 transition-colors hover:text-white
                   after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                   {{ request()->routeIs('admin.workshop') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Workshop
                </a>

                <a href="{{ route('admin.wdc') }}"
                    class="relative pb-1 transition-colors hover:text-white
                   after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                    {{ request()->routeIs('admin.wdc') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    WDC
                </a>

                <a href="{{ route('admin.muc') }}"
                    class="relative pb-1 transition-colors hover:text-white
                after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                {{ request()->routeIs('admin.muc') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    MUC
                </a>

                <a href="{{ route('admin.merch') }}"
                    class="relative pb-1 transition-colors hover:text-white
                after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                {{ request()->routeIs('admin.merch') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Merch
                </a>

                <a href="{{ route('akun.edit') }}"
                    class="relative pb-1 transition-colors hover:text-white
                   after:absolute after:left-0 after:bottom-0 after:h-[2px] after:bg-white after:transition-all
                   {{ request()->routeIs('akun.*') ? 'text-white after:w-full' : 'after:w-0 hover:after:w-full' }}">
                    Akun
                </a>

            </div>
        </div>
    </div>
</nav>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

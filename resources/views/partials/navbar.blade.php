<nav class="w-full bg-[#030841] font-jersey fixed top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="/" class="flex items-center gap-2">
                <img src="/assets/logo_ifest.png" alt="logo_ifest"
                    class="w-24 drop-shadow-[0_0_4px_rgba(255,255,255,0.3)]" />
                <span class="text-white text-xl">IFEST #14</span>
            </a>
        </div>

        <ul class="hidden lg:flex gap-10 text-white tracking-widest text-lg">
            <li class="hover:text-[#FFB700] cursor-pointer flex items-center gap-2 relative group">
                <button id="kompetisiDropdownButton" class="flex items-center gap-2">
                    ACARA
                    <img src="/assets/dropdown_d.svg" class="w-4 group-hover:hidden transition-transform duration-300"
                        alt="" id="kompetisiArrow">
                    <img src="/assets/dropdown_d_yellow.svg"
                        class="w-4 hidden group-hover:block transition-transform duration-300" alt=""
                        id="kompetisiArrowYellow">
                </button>
                <div id="kompetisiDropdownMenu"
                    class="absolute top-full left-0 hidden bg-[#030841] mt-2 w-72 rounded-lg border border-white shadow-lg z-50 text-white">
                    <a href="/muc" class="block px-4 py-3 hover:text-[#FFB700]">Mobile UI/UX Competition
                        [MUC]</a>
                    <a href="/wdc" class="block px-4 py-3 hover:text-[#FFB700]">Web Development Competition
                        [WDC]</a>
                    <a href="/workshop" class="block px-4 py-3 hover:text-[#FFB700]">Workshop</a>
                </div>
            </li>
            <a href="/sponsorship">
                <li class="hover:text-[#FFB700] cursor-pointer">SPONSORSHIP</li>
            </a>
            <a href="/merch">
                <li class="hover:text-[#FFB700] cursor-pointer">MERCH</li>
            </a>
            <a href="/gallery">
                <li class="hover:text-[#FFB700] cursor-pointer">GALERI</li>
            </a>
            <a href="/about-us">
                <li class="hover:text-[#FFB700] cursor-pointer">TENTANG KAMI</li>
            </a>
        </ul>

        @if (Route::has('login'))
            <div class="flex items-center gap-4">
                @auth
                    <a href="/dashboard"
                        class="hidden lg:block bg-[#FFB700] text-black px-6 py-2 rounded-full text-lg tracking-widest hover:text-white transition">DASHBOARD</a>
                    <button id="mobileMenuButton" class="lg:hidden py-2 rounded-md focus:outline-none z-50">
                        <img id="mobileMenuIcon" src="/assets/hamburger.svg" alt="menu" class="w-5 h-5">
                    </button>
                @else
                    <a href="/login"
                        class="hidden lg:block bg-[#FFB700] text-black px-6 py-2 rounded-full text-lg tracking-widest hover:text-white transition">LOGIN</a>
                    <button id="mobileMenuButton" class="lg:hidden py-2 rounded-md focus:outline-none z-50">
                        <img id="mobileMenuIcon" src="/assets/hamburger.svg" alt="menu" class="w-5 h-5">
                    </button>
                @endauth
            </div>
        @endif
</nav>

<div id="mobileMenu"
    class="hidden fixed inset-0 bg-[#030841] text-white z-40 flex flex-col justify-between pt-20 text-xl font-jersey">
    <ul class="flex flex-col">
        <li>
            <button id="mobileKompetisiButton"
                class="group w-full text-left px-6 py-3 flex justify-between items-center hover:text-[#FFB700]">
                ACARA
                <div class="flex items-center">
                    <img src="/assets/dropdown_d.svg" class="w-5 group-hover:hidden transition-transform duration-300"
                        alt="" id="mobileKompetisiArrow">
                    <img src="/assets/dropdown_d_yellow.svg"
                        class="w-5 hidden group-hover:block transition-transform duration-300" alt=""
                        id="mobileKompetisiArrowYellow">
                </div>
            </button>
            <div id="mobileKompetisiMenu" class="hidden flex flex-col bg-[#030841]">
                <a href="/muc" class="px-8 py-2 hover:text-[#FFB700]">Mobile UI/UX Competition [MUC]</a>
                <a href="/wdc" class="px-8 py-2 hover:text-[#FFB700]">Web Development Competition
                    [WDC]</a>
                <a href="/workshop" class="px-8 py-2 hover:text-[#FFB700]">Workshop</a>

            </div>
        </li>
        <li><a href="/sponsorship" class="block px-6 py-3 hover:text-[#FFB700]">SPONSORSHIP</a></li>
        <li><a href="/merch" class="block px-6 py-3 hover:text-[#FFB700]">MERCH</a></li>
        <li><a href="/gallery" class="block px-6 py-3 hover:text-[#FFB700]">GALERI</a></li>
        <li><a href="/about-us" class="block px-6 py-3 hover:text-[#FFB700]">TENTANG KAMI</a></li>
        @if (Route::has('login'))
            <li>
                @auth
                    <a href="/dashboard"
                        class="flex bg-[#FFB700] mx-6 my-3 px-6 py-2 justify-center items-center text-[#030841] hover:text-white rounded-lg">DASHBOARD</a>
                @else
                    <a href="/login"
                        class="flex bg-[#FFB700] mx-6 my-3 px-6 py-2 justify-center items-center text-[#030841] hover:text-white rounded-lg">LOGIN</a>
                @endauth
            </li>
        @endif
    </ul>
    <img src="/assets/cloud.svg" alt="cloud" class="w-full h-auto object-cover">
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('nav');

        const kompetisiDropdownButton = document.getElementById('kompetisiDropdownButton');
        const kompetisiDropdownMenu = document.getElementById('kompetisiDropdownMenu');
        const kompetisiArrow = document.getElementById('kompetisiArrow');
        const kompetisiArrowYellow = document.getElementById('kompetisiArrowYellow');

        if (kompetisiDropdownButton) {
            kompetisiDropdownButton.addEventListener('click', e => {
                e.stopPropagation();
                kompetisiDropdownMenu.classList.toggle('hidden');
                kompetisiArrow.classList.toggle('rotate-180');
                kompetisiArrowYellow.classList.toggle('rotate-180');
            });
        }

        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuIcon = document.getElementById('mobileMenuIcon');

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', e => {
                e.stopPropagation();
                mobileMenu.classList.toggle('hidden');
                mobileMenuIcon.src = mobileMenu.classList.contains('hidden') ?
                    '/assets/hamburger.svg' :
                    '/assets/x.svg';

            });
        }

        const mobileKompetisiButton = document.getElementById('mobileKompetisiButton');
        const mobileKompetisiMenu = document.getElementById('mobileKompetisiMenu');
        const mobileKompetisiArrow = document.getElementById('mobileKompetisiArrow');
        const mobileKompetisiArrowYellow = document.getElementById('mobileKompetisiArrowYellow');

        if (mobileKompetisiButton) {
            mobileKompetisiButton.addEventListener('click', e => {
                e.stopPropagation();
                mobileKompetisiMenu.classList.toggle('hidden');
                mobileKompetisiArrow.classList.toggle('rotate-180');
                mobileKompetisiArrowYellow.classList.toggle('rotate-180');
            });
        }

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', () => {
            if (kompetisiDropdownMenu && !kompetisiDropdownMenu.classList.contains('hidden')) {
                kompetisiDropdownMenu.classList.add('hidden');
                kompetisiArrow.classList.remove('rotate-180');
                kompetisiArrowYellow.classList.remove('rotate-180');
            }
            if (mobileKompetisiMenu && !mobileKompetisiMenu.classList.contains('hidden')) {
                mobileKompetisiMenu.classList.add('hidden');
                mobileKompetisiArrow.classList.remove('rotate-180');
                mobileKompetisiArrowYellow.classList.remove('rotate-180');
            }
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                mobileMenuIcon.src = '/assets/hamburger.svg';
            }
        });

        if (mobileMenu) mobileMenu.addEventListener('click', e => e.stopPropagation());
        if (kompetisiDropdownMenu) kompetisiDropdownMenu.addEventListener('click', e => e.stopPropagation());
        if (mobileKompetisiMenu) mobileKompetisiMenu.addEventListener('click', e => e.stopPropagation());

        function handleResize() {
            if (window.innerWidth < 962) {
                kompetisiDropdownMenu?.classList.add('hidden');
                kompetisiArrow?.classList.remove('rotate-180');
                kompetisiArrowYellow?.classList.remove('rotate-180');
            } else {
                mobileMenu?.classList.add('hidden');
                mobileKompetisiMenu?.classList.add('hidden');
                mobileKompetisiArrow?.classList.remove('rotate-180');
                mobileMenuIcon.src = '/assets/hamburger.svg';
            }
        }

        window.addEventListener('resize', handleResize);
        window.addEventListener('load', handleResize);
    });
</script>

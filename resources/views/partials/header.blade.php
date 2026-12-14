<!-- ================= HEADER ================= -->
<header class="fixed inset-x-0 top-0 z-50 border-b border-[#E5E5E5] bg-white">
    <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-5 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Gravity Studio Beranda">
            <img src="{{ asset('logo.png') }}" class="h-10 w-auto" alt="Logo Gravity Studio">
            <span class="hidden text-[14px] font-semibold tracking-[0.01em] text-[#252525] sm:inline">Gravity Studio</span>
        </a>

        <nav class="hidden items-center gap-8 text-[13px] font-medium text-[#777777] lg:flex" aria-label="Navigasi utama">
            <a class="border-b border-[#252525] pb-1 text-[#252525]" href="{{ url('/') }}">Beranda</a>
            <a class="border-b border-transparent pb-1 transition hover:border-[#777777] hover:text-[#252525]" href="{{ route('packages.index') }}">Paket</a>
            <a class="border-b border-transparent pb-1 transition hover:border-[#777777] hover:text-[#252525]" href="{{ route('galeri') }}">Galeri</a>
            <a class="border-b border-transparent pb-1 transition hover:border-[#777777] hover:text-[#252525]" href="{{ url('/#tracking') }}">Lacak Reservasi</a>
            <a class="border-b border-transparent pb-1 transition hover:border-[#777777] hover:text-[#252525]" href="https://wa.me/6285265421321" target="_blank">Hubungi</a>
        </nav>

        <div class="flex items-center gap-3">
            @auth
                <div class="relative hidden lg:block">
                    <button id="profile-toggle" type="button" class="flex h-10 w-10 items-center justify-center border border-[#E5E5E5] text-[#252525] transition hover:bg-[#F5F5F5]" aria-label="Menu akun">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </button>

                    <div id="profile-menu" class="absolute right-0 mt-3 hidden w-56 border border-[#E5E5E5] bg-white p-2 shadow-lg">
                        <div class="border-b border-[#E5E5E5] px-3 py-3">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Akun Saya</p>
                            <p class="mt-1 truncate text-sm font-semibold text-[#252525]">{{ Auth::user()->name }}</p>
                        </div>
                        <a href="{{ route('reservations.index') }}" class="mt-1 block px-3 py-3 text-sm text-[#555555] hover:bg-[#F5F5F5]">Riwayat Reservasi</a>
                        <a href="{{ route('profile.show') }}" class="block px-3 py-3 text-sm text-[#555555] hover:bg-[#F5F5F5]">Profil Saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-3 py-3 text-left text-sm text-[#777777] hover:bg-[#F5F5F5]">Logout</button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="hidden border border-[#252525] px-5 py-2.5 text-[13px] font-semibold text-[#252525] transition hover:bg-[#252525] hover:text-white lg:inline-flex">Masuk</a>
            @endguest

            <button id="mobile-toggle" type="button" class="flex h-10 w-10 items-center justify-center text-[#252525] lg:hidden" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-width="1.6" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- MOBILE DROPDOWN -->
    <div id="mobile-dropdown" class="absolute right-0 top-full z-50 mt-2 hidden w-full max-w-xs overflow-hidden border border-[#E5E5E5] bg-white">
        <div class="p-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">
                <span class="font-semibold">Beranda</span>
            </a>

            <a href="{{ route('packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">
                <span class="font-semibold">Paket</span>
            </a>

            <a href="{{ route('galeri') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">
                <span class="font-semibold">Galeri</span>
            </a>

            <a href="{{ url('/#tracking') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">
                <span class="font-semibold">Lacak Reservasi</span>
            </a>

            <a href="https://wa.me/6285265421321" target="_blank" class="flex items-center gap-3 px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">
                <span class="font-semibold">Hubungi</span>
            </a>

            @auth
                <div class="my-2 border-t border-[#E5E5E5]"></div>
                <a href="{{ route('reservations.index') }}" class="block px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">Riwayat Reservasi</a>
                <a href="{{ route('profile.show') }}" class="block px-3 py-2.5 text-sm text-[#252525] hover:bg-[#F5F5F5]">Profil Saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2.5 text-left text-sm text-[#777777] hover:bg-[#F5F5F5]">Logout</button>
                </form>
            @endauth

            @guest
                <div class="my-2 border-t border-[#E5E5E5]"></div>
                <a href="{{ route('login') }}" class="mt-2 block bg-[#252525] px-3 py-3 text-center text-sm font-semibold text-white">Masuk</a>
            @endguest
        </div>
    </div>
</header>

<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileDropdown = document.getElementById('mobile-dropdown');
    const profileToggle = document.getElementById('profile-toggle');
    const profileMenu = document.getElementById('profile-menu');

    mobileToggle?.addEventListener('click', () => mobileDropdown?.classList.toggle('hidden'));
    profileToggle?.addEventListener('click', (event) => {
        event.stopPropagation();
        profileMenu?.classList.toggle('hidden');
    });

    document.addEventListener('click', (event) => {
        if (profileMenu && profileToggle && !profileToggle.contains(event.target) && !profileMenu.contains(event.target)) {
            profileMenu.classList.add('hidden');
        }
        if (mobileDropdown && mobileToggle && !mobileToggle.contains(event.target) && !mobileDropdown.contains(event.target)) {
            mobileDropdown.classList.add('hidden');
        }
    });
});
</script>

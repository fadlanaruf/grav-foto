<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gravity Photography — Studio Fotografi Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; }
        .font-editorial { font-family:'Playfair Display',serif; }
        .nav-link { position:relative; }
        .nav-link:after { content:""; position:absolute; left:0; bottom:-8px; width:0; height:1px; background:#252525; transition:.25s ease; }
        .nav-link:hover:after { width:100%; }
        .hero-image { clip-path:polygon(7% 0,100% 0,100% 100%,0 100%); }
        .gallery-image { transition:transform .55s ease; }
        .gallery-item:hover .gallery-image { transform:scale(1.025); }
        .service-image { transition:transform .55s ease; }
        .service-item:hover .service-image { transform:scale(1.03); }
        .field-control { width:100%; border:0; border-bottom:1px solid var(--line); background:transparent; padding:12px 0; color:var(--ink); outline:none; }
        .field-control:focus { border-bottom-color:var(--ink); }
        @media (max-width:767px) {
            .hero-image { clip-path:none; }
        }
    </style>
</head>
<body>

<header class="fixed inset-x-0 top-0 z-50 border-b border-[#E5E5E5] bg-white">
    <div class="mx-auto flex h-[76px] max-w-[1280px] items-center justify-between px-5 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Gravity Studio Beranda">
            <img src="{{ asset('logo.png') }}" alt="Gravity Photography" class="h-10 w-auto">
            <span class="hidden text-[15px] font-semibold tracking-[0.02em] sm:inline">Gravity Photography</span>
        </a>

        <nav class="hidden items-center gap-8 text-[13px] font-medium text-[#555555] lg:flex" aria-label="Navigasi utama">
            <a class="nav-link text-[#252525]" href="{{ url('/') }}">Beranda</a>
            <a class="nav-link" href="{{ route('packages.index') }}">Paket</a>
            <a class="nav-link" href="{{ route('galeri') }}">Galeri</a>
            <a class="nav-link" href="{{ url('/#tracking') }}">Lacak Reservasi</a>
            <a class="nav-link" href="https://wa.me/6285265421321" target="_blank">Hubungi</a>
        </nav>

        <div class="flex items-center gap-3">
            @auth
                <div class="relative hidden lg:block">
                    <button id="profile-toggle" type="button" class="flex h-10 w-10 items-center justify-center border border-[#E5E5E5] text-[#252525]" aria-label="Menu akun">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </button>
                    <div id="profile-menu" class="absolute right-0 mt-3 hidden w-56 border border-[#E5E5E5] bg-white p-2 shadow-lg">
                        <p class="border-b border-[#E5E5E5] px-3 py-3 text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <a href="{{ route('reservations.index') }}" class="block px-3 py-3 text-sm hover:bg-[#F5F5F5]">Riwayat Reservasi</a>
                        <a href="{{ route('profile.show') }}" class="block px-3 py-3 text-sm hover:bg-[#F5F5F5]">Profil Saya</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full px-3 py-3 text-left text-sm text-[#777777] hover:bg-[#F5F5F5]">Keluar</button></form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden border border-[#252525] px-5 py-2.5 text-[13px] font-semibold transition hover:bg-[#252525] hover:text-white lg:inline-flex">Masuk</a>
            @endauth

            <button id="mobile-toggle" type="button" class="flex h-10 w-10 items-center justify-center lg:hidden" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-[#E5E5E5] bg-white px-5 py-5 lg:hidden">
        <div class="mx-auto flex max-w-[1280px] flex-col text-sm">
            <a class="border-b border-[#F0F0F0] py-3" href="{{ url('/') }}">Beranda</a>
            <a class="border-b border-[#F0F0F0] py-3" href="{{ route('packages.index') }}">Paket</a>
            <a class="border-b border-[#F0F0F0] py-3" href="{{ route('galeri') }}">Galeri</a>
            <a class="border-b border-[#F0F0F0] py-3" href="{{ url('/#tracking') }}">Lacak Reservasi</a>
            <a class="border-b border-[#F0F0F0] py-3" href="https://wa.me/6285265421321" target="_blank">Hubungi</a>
            @guest <a class="mt-4 bg-[#252525] py-3 text-center font-semibold text-white" href="{{ route('login') }}">Masuk</a> @endguest
        </div>
    </nav>
</header>

<main>
    <section class="relative min-h-[680px] overflow-hidden pt-[76px]">
        <div class="mx-auto grid min-h-[604px] max-w-[1280px] grid-cols-1 px-5 md:grid-cols-[44%_56%] lg:px-8">
            <div class="flex items-center pb-32 pt-14 md:pb-24 md:pt-20">
                <div class="relative z-10 max-w-[560px] md:-mr-16">
                    <p class="mb-5 text-[11px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Gravity Photography · Pekanbaru</p>
                    <h1 class="font-editorial text-[52px] leading-[1.02] tracking-[-0.025em] text-[#252525] sm:text-[68px] lg:text-[78px]">
                        Come and Get<br>Your Moments
                    </h1>
                    <p class="mt-7 max-w-md text-[15px] leading-7 text-[#777777]">
                        Studio foto profesional dengan layanan premium dan hasil berkualitas tinggi.
                    </p>
                    <a href="#reservation" class="mt-9 inline-flex items-center gap-4 border-b border-[#252525] pb-2 text-[13px] font-semibold">
                        Reservasi Sekarang
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
            <div class="hero-image absolute inset-y-[76px] right-0 w-[62%] max-md:relative max-md:inset-auto max-md:w-full max-md:h-[360px]">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?q=85&w=1800&auto=format&fit=crop" alt="Momen pernikahan yang diabadikan secara profesional" class="h-full w-full object-cover">
            </div>
        </div>

        <div id="reservation" class="relative z-20 mx-auto -mt-[128px] max-w-[1280px] px-5 md:-mt-20 lg:px-8">
            <form action="{{ route('reservations.create') }}" method="GET" class="grid border border-[#E5E5E5] bg-white md:grid-cols-[1fr_1fr_0.75fr_auto]">
                <div class="px-6 py-5 md:border-r md:border-[#E5E5E5]">
                    <label for="category" class="mb-1 block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">Kategori</label>
                    <select id="category" name="category" class="field-control text-sm">
                        <option value="">Pilih Kategori</option>
                        <option value="keluarga">Keluarga</option>
                        <option value="personal">Model / Personal</option>
                        <option value="prewedding">Prewedding</option>
                        <option value="wedding">Wedding</option>
                        <option value="corporate">Corporate</option>
                        <option value="ultah">Ulang Tahun</option>
                        <option value="dokumentasi">Dokumentasi</option>
                        <option value="lamaran">Lamaran</option>
                        <option value="martupol">Martupol</option>
                        <option value="maternity">Maternity</option>
                    </select>
                </div>
                <div class="px-6 py-5 md:border-r md:border-[#E5E5E5]">
                    <label for="photo_date" class="mb-1 block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">Tanggal</label>
                    <input id="photo_date" type="date" name="photo_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="field-control text-sm">
                </div>
                <div class="px-6 py-5">
                    <label for="photo_time" class="mb-1 block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">Waktu</label>
                    <input id="photo_time" type="time" name="photo_time" class="field-control text-sm">
                </div>
                <button type="submit" class="m-2 bg-[#252525] px-8 py-5 text-sm font-semibold text-white transition hover:bg-[#111111]">Reservasi Sekarang</button>
            </form>
        </div>
    </section>

    <section id="tracking" class="bg-[#F5F5F5] py-24">
        <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
            <div class="grid items-end gap-10 md:grid-cols-[1fr_1.15fr]">
                <div>
                    <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#777777]">Status Pemesanan</p>
                    <h2 class="font-editorial text-[42px] leading-tight sm:text-[52px]">Lacak Status<br>Reservasi</h2>
                </div>
                <div>
                    <p class="mb-7 max-w-lg text-sm leading-7 text-[#777777]">Masukkan ID Reservasi untuk melihat status pemesanan, jadwal, dan progres foto.</p>
                    <form action="{{ route('reservations.track') }}" method="POST" class="flex border-b border-[#252525]">
                        @csrf
                        <label for="reservation-code" class="sr-only">ID Reservasi</label>
                        <input id="reservation-code" type="text" name="code" placeholder="Masukkan ID Reservasi" required class="min-w-0 flex-1 bg-transparent px-1 py-4 text-sm outline-none">
                        <button type="submit" class="px-2 text-[12px] font-semibold uppercase tracking-[0.12em]">Cek Status →</button>
                    </form>
                    <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-[11px] text-[#777777]">
                        <span>○ Menunggu Konfirmasi</span><span>○ Proses Edit</span><span>○ Selesai</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
            <div class="mb-12 flex flex-col items-start justify-between gap-5 md:flex-row md:items-end">
                <div>
                    <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#777777]">Selected Works</p>
                    <h2 class="font-editorial text-[42px] leading-tight sm:text-[52px]">Galeri Karya Kami</h2>
                </div>
                <p class="max-w-md text-sm leading-7 text-[#777777]">Lihat hasil jepretan terbaik dari berbagai momen yang telah kami abadikan.</p>
            </div>

            <div class="grid grid-cols-2 gap-3 md:grid-cols-12 md:gap-4">
                @for($galleryIndex = 0; $galleryIndex < 5; $galleryIndex++)
                    @php
                        $galleryAlbum = $albums->get($galleryIndex);
                        $galleryImage = null;

                        if ($galleryAlbum) {
                            if ($galleryAlbum->cover_image) {
                                $galleryImage = asset('storage/'.$galleryAlbum->cover_image);
                            } elseif ($galleryAlbum->photos->isNotEmpty()) {
                                $galleryImage = asset('storage/'.$galleryAlbum->photos->first()->photo_path);
                            }
                        }

                        $galleryClasses = match ($galleryIndex) {
                            0 => 'gallery-item col-span-2 overflow-hidden md:col-span-5 md:row-span-2',
                            1 => 'gallery-item col-span-1 overflow-hidden md:col-span-3',
                            2 => 'gallery-item col-span-1 overflow-hidden md:col-span-4',
                            3 => 'gallery-item col-span-1 overflow-hidden md:col-span-4',
                            default => 'gallery-item col-span-1 overflow-hidden md:col-span-3',
                        };
                        $galleryImageClasses = $galleryIndex === 0
                            ? 'gallery-image h-[420px] w-full object-cover md:h-[680px]'
                            : 'gallery-image h-[260px] w-full object-cover md:h-[330px]';
                    @endphp

                    <figure class="{{ $galleryClasses }}">
                        @if($galleryImage)
                            <img class="{{ $galleryImageClasses }}" src="{{ $galleryImage }}" alt="{{ $galleryAlbum->title }}">
                        @endif
                    </figure>
                @endfor
            </div>

            <div class="mt-10 text-center"><a href="{{ route('galeri') }}" class="inline-flex border-b border-[#252525] pb-2 text-[13px] font-semibold">Lihat Lebih Banyak <span class="ml-3">→</span></a></div>
        </div>
    </section>

    <section class="border-t border-[#E5E5E5] py-24">
        <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
            <div class="mb-12 flex flex-col items-start justify-between gap-5 md:flex-row md:items-end">
                <div><p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#777777]">Photography Services</p><h2 class="font-editorial text-[42px] leading-tight sm:text-[52px]">Layanan Kami</h2></div>
                <p class="max-w-md text-sm leading-7 text-[#777777]">Berbagai paket foto yang disesuaikan dengan kebutuhan Anda.</p>
            </div>

            <div class="grid gap-x-5 gap-y-10 md:grid-cols-2 xl:grid-cols-4">
                @foreach($packages as $package)
                    @php
                        $image = filled($package->image_path) ? asset('storage/'.$package->image_path) : null;
                    @endphp
                    <article class="service-item">
                        <div class="mb-5 h-[280px] overflow-hidden bg-[#F5F5F5]">
                            @if($image)
                                <img class="service-image h-full w-full object-cover" src="{{ $image }}" alt="Paket foto {{ $package->name }}">
                            @endif
                        </div>
                        <div class="flex items-start justify-between gap-3 border-t border-[#252525] pt-4">
                            <div><h3 class="font-editorial text-2xl">{{ $package->name }}</h3><p class="mt-2 text-xs text-[#777777]">{{ $package->duration_minutes }} menit</p></div>
                            <p class="text-sm font-semibold">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12 text-center"><a href="{{ route('packages.index') }}" class="inline-flex border-b border-[#252525] pb-2 text-[13px] font-semibold">Lihat Semua Paket <span class="ml-3">→</span></a></div>
        </div>
    </section>

    <section class="bg-[#252525] text-white">
        <div class="mx-auto flex max-w-[1280px] flex-col items-start justify-between gap-8 px-5 py-20 md:flex-row md:items-center lg:px-8">
            <div><p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#BBBBBB]">Reservasi Studio</p><h2 class="font-editorial text-[42px] leading-tight sm:text-[52px]">Siap Memulai Sesi Foto?</h2><p class="mt-4 text-sm text-[#BBBBBB]">Reservasi sekarang dan dapatkan foto pertama Anda.</p></div>
            <button type="button" onclick="handleReservation()" class="shrink-0 bg-white px-7 py-4 text-[13px] font-semibold text-[#252525] transition hover:bg-[#F5F5F5]">Reservasi Sekarang</button>
        </div>
    </section>
</main>

<footer class="bg-[#252525] text-[#B8B8B8]">
    <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
        <div class="grid gap-12 border-t border-[#454545] py-16 md:grid-cols-[1.5fr_0.7fr_0.8fr_1.3fr]">
            <div>
                <div class="mb-6 flex items-center gap-3 text-white"><img src="{{ asset('logo.png') }}" alt="Gravity Photography" class="h-11 w-auto"><span class="font-editorial text-xl">Gravity Studio</span></div>
                <p class="max-w-xs text-sm leading-7">Studio foto profesional dengan layanan premium dan hasil berkualitas tinggi untuk segala kebutuhan Anda.</p>
            </div>
            <div><h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.14em] text-white">Layanan</h3><ul class="space-y-3 text-sm"><li>Prewedding</li><li>Keluarga</li><li>Model</li><li>Wedding</li></ul></div>
            <div><h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.14em] text-white">Informasi</h3><ul class="space-y-3 text-sm"><li><a href="{{ url('/') }}" class="hover:text-white">Tentang Kami</a></li><li><a href="{{ route('galeri') }}" class="hover:text-white">Galeri</a></li><li><a href="https://wa.me/6285265421321" class="hover:text-white">Kontak</a></li></ul></div>
            <div><h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.14em] text-white">Kontak</h3><ul class="space-y-4 text-sm"><li>+62 852-6542-1321</li><li>gravityphotopku@gmail.com</li><li>Jl. Mekar Sari No.46, Tengkerang Selatan, Kec. Bukit Raya, Pekanbaru, Riau 28125</li><li><a href="https://www.instagram.com/gravity_photo/" target="_blank" class="hover:text-white">Instagram</a></li></ul></div>
        </div>
        <div class="flex flex-col gap-3 border-t border-[#454545] py-6 text-xs md:flex-row md:items-center md:justify-between"><p>© 2026 Gravity Photography.</p><p>Semua Hak Dilindungi.</p></div>
    </div>
</footer>

<script>
const mobileToggle = document.getElementById('mobile-toggle');
const mobileMenu = document.getElementById('mobile-menu');
mobileToggle?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

const profileToggle = document.getElementById('profile-toggle');
const profileMenu = document.getElementById('profile-menu');
profileToggle?.addEventListener('click', (event) => { event.stopPropagation(); profileMenu.classList.toggle('hidden'); });
document.addEventListener('click', (event) => { if (profileMenu && !profileMenu.contains(event.target) && !profileToggle?.contains(event.target)) profileMenu.classList.add('hidden'); });

function handleReservation() {
    @auth
        window.location.href = '{{ route("reservations.create") }}';
    @else
        window.location.href = '{{ route("login") }}';
    @endauth
}
</script>
</body>
</html>

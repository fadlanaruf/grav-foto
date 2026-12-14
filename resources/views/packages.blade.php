<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Foto — Gravity Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; }
        .font-editorial { font-family:'Playfair Display',serif; }
        .package-card .package-image { transition:transform .55s ease; }
        .package-card:hover .package-image { transform:scale(1.025); }
        .category-tab { border-bottom:1px solid transparent; }
        .category-tab.active { border-color:#252525; color:#252525; }
        .filter-scroll { scrollbar-width:none; }
        .filter-scroll::-webkit-scrollbar { display:none; }
    </style>
</head>
<body>

@include('partials.header')

<main>
    <header class="pt-[76px]">
        <div class="mx-auto max-w-7xl px-5 pb-16 pt-20 md:pb-20 md:pt-24 lg:px-8">
            <div class="grid items-end gap-10 md:grid-cols-[1.25fr_0.75fr]">
                <div>
                    <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Photography Collection</p>
                    <h1 class="font-editorial max-w-3xl text-[48px] leading-[1.02] tracking-[-0.025em] text-[#252525] sm:text-[58px] lg:text-[72px]">
                        Find the Perfect<br>Package
                    </h1>
                </div>
                <p class="max-w-md pb-2 text-[15px] leading-7 text-[#777777] md:justify-self-end">
                    Setiap momen memiliki cerita. Temukan layanan fotografi yang tepat untuk mengabadikan cerita Anda bersama Gravity Studio.
                </p>
            </div>
        </div>
    </header>

    <section class="border-y border-[#E5E5E5]">
        <div class="filter-scroll mx-auto flex max-w-7xl items-center gap-8 overflow-x-auto px-5 lg:px-8" role="navigation" aria-label="Filter kategori paket">
            <button type="button" data-filter="all" class="category-tab active shrink-0 py-5 text-[13px] font-semibold text-[#777777]">Semua Paket</button>
            <button type="button" data-filter="keluarga" class="category-tab shrink-0 py-5 text-[13px] font-medium text-[#777777]">Keluarga</button>
            <button type="button" data-filter="model" class="category-tab shrink-0 py-5 text-[13px] font-medium text-[#777777]">Model</button>
            <button type="button" data-filter="prewedding" class="category-tab shrink-0 py-5 text-[13px] font-medium text-[#777777]">Prewedding</button>
            <button type="button" data-filter="wedding" class="category-tab shrink-0 py-5 text-[13px] font-medium text-[#777777]">Wedding</button>
        </div>
    </section>

    <section class="py-16 md:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            @if($packages->isEmpty())
                <div class="border border-[#E5E5E5] py-24 text-center">
                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">No Packages</p>
                    <h2 class="font-editorial text-3xl">Belum ada paket tersedia</h2>
                    <p class="mt-3 text-sm text-[#777777]">Mohon kembali lagi nanti untuk melihat paket foto terbaru kami.</p>
                </div>
            @else
                <div id="package-grid" class="grid gap-x-5 gap-y-12 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($packages as $package)
                        @php
                            $category = strtolower($package->category ?? $package->name);
                            $categoryKey = str_contains($category, 'keluarga') ? 'keluarga'
                                : (str_contains($category, 'model') || str_contains($category, 'personal') ? 'model'
                                : (str_contains($category, 'pre') ? 'prewedding'
                                : (str_contains($category, 'wedding') ? 'wedding' : $category)));
                            $nameKey = strtolower($package->name);
                            $image = filled($package->image_path) ? asset('storage/'.$package->image_path) : null;
                            $categoryLabel = match($categoryKey) {
                                'keluarga' => 'Keluarga',
                                'model' => 'Model',
                                'prewedding' => 'Prewedding',
                                'wedding' => 'Wedding',
                                default => $package->category ? ucfirst($package->category) : 'Photography',
                            };
                        @endphp

                        <article class="package-card" data-category="{{ $categoryKey }}">
                            @if($image)
                                <div class="mb-5 aspect-4/5 overflow-hidden bg-[#F5F5F5]">
                                    <img src="{{ $image }}" alt="Paket {{ $package->name }} Gravity Studio" class="package-image h-full w-full object-cover">
                                </div>
                            @endif

                            <div class="border-t border-[#252525] pt-5">
                                <div class="mb-4 flex items-start justify-between gap-4">
                                    <div>
                                        <p class="mb-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">{{ $categoryLabel }}</p>
                                        <h2 class="font-editorial text-[28px] leading-tight">{{ $package->name }}</h2>
                                    </div>
                                    <p class="shrink-0 pt-5 text-[15px] font-semibold">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                                </div>

                                @if($package->description)
                                    <p class="mb-5 min-h-[72px] text-[13px] leading-6 text-[#777777]">{{ Str::limit(strip_tags($package->description), 118) }}</p>
                                @endif

                                <div class="mb-5 flex flex-wrap gap-x-5 gap-y-2 border-y border-[#E5E5E5] py-3 text-[12px] text-[#777777]">
                                    <span>{{ $package->duration_minutes }} menit</span>
                                    <span>{{ $package->location === 'indoor' ? 'Indoor' : 'Outdoor' }}</span>
                                </div>

                                <button type="button" onclick="handleReservation({{ $package->id }})" class="flex w-full items-center justify-between border-b border-[#252525] pb-2 text-[13px] font-semibold">
                                    Reservasi Paket
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p id="empty-filter" class="hidden border border-[#E5E5E5] py-16 text-center text-sm text-[#777777]">Belum ada paket pada kategori ini.</p>
            @endif
        </div>
    </section>

    <section class="bg-[#252525] text-white">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-5 py-16 md:flex-row md:items-center lg:px-8">
            <div>
                <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#BBBBBB]">Reservasi Studio</p>
                <h2 class="font-editorial text-[42px] leading-tight sm:text-[52px]">Siap Memulai Sesi Foto?</h2>
                <p class="mt-4 text-sm text-[#BBBBBB]">Reservasi sekarang dan dapatkan foto pertama Anda.</p>
            </div>
            <button type="button" onclick="handleReservation()" class="shrink-0 bg-white px-7 py-4 text-[13px] font-semibold text-[#252525] transition hover:bg-[#F5F5F5]">Reservasi Sekarang</button>
        </div>
    </section>
</main>

<script>
function handleReservation(packageId = null) {
    const url = packageId
        ? '{{ route("reservations.create") }}?photo_package_id=' + encodeURIComponent(packageId)
        : '{{ route("reservations.create") }}';
    window.location.href = url;
}

document.querySelectorAll('[data-filter]').forEach((tab) => {
    tab.addEventListener('click', () => {
        const filter = tab.dataset.filter;
        document.querySelectorAll('[data-filter]').forEach((item) => item.classList.remove('active'));
        tab.classList.add('active');

        let visibleCount = 0;
        document.querySelectorAll('.package-card').forEach((card) => {
            const matches = filter === 'all' || card.dataset.category === filter;
            card.classList.toggle('hidden', !matches);
            if (matches) visibleCount++;
        });

        document.getElementById('empty-filter')?.classList.toggle('hidden', visibleCount !== 0);
    });
});
</script>

</body>
</html>

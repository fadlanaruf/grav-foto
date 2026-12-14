<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri — Gravity Photography</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; overflow-x:hidden; }
        .font-editorial { font-family:'Playfair Display',serif; }
        .gallery-item { overflow:hidden; background:#F5F5F5; }
        .gallery-item img { transition:transform .55s ease; }
        .gallery-item:hover img { transform:scale(1.025); }
        .gallery-overlay { background:linear-gradient(to top, rgba(37,37,37,.78), rgba(37,37,37,0) 65%); }
        .gallery-item:active img { transform:scale(.99); }
        .category-tab { border-bottom:1px solid transparent; }
        .category-tab[aria-pressed="true"] { border-color:#252525; color:#252525; }
        .filter-scroll { scrollbar-width:none; }
        .filter-scroll::-webkit-scrollbar { display:none; }
        .album-modal-enter { opacity:1; }
    </style>
</head>
<body class="bg-white text-[#252525] antialiased">
    @php
        $galleryCategories = $albums
            ->filter(function ($album) {
                return filled($album->category) && ($album->cover_image || $album->photos->isNotEmpty());
            })
            ->map(function ($album) {
                return trim($album->category);
            })
            ->filter()
            ->unique(function ($category) {
                return mb_strtolower($category);
            })
            ->sortBy(function ($category) {
                return mb_strtolower($category);
            })
            ->values();
    @endphp

    @include('partials.header')

    <main class="pt-[76px]">
        <section class="border-b border-[#E5E5E5]">
            <div class="mx-auto max-w-7xl px-5 pb-14 pt-16 md:pb-16 md:pt-20 lg:px-8">
                <div class="grid items-end gap-8 md:grid-cols-[1.25fr_0.75fr]">
                    <div>
                        <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Photography Portfolio</p>
                        <h1 class="font-editorial max-w-3xl text-[48px] leading-[1.02] tracking-[-0.025em] sm:text-[58px] lg:text-[72px]">Stories Through Our Lens</h1>
                    </div>
                    <p class="max-w-md text-[15px] leading-7 text-[#777777] md:justify-self-end">Setiap foto menyimpan cerita dan kenangan. Jelajahi berbagai momen yang telah diabadikan melalui lensa Gravity Studio.</p>
                </div>
            </div>
        </section>

        <nav class="filter-scroll flex gap-8 overflow-x-auto border-b border-[#E5E5E5] px-5 lg:px-8" aria-label="Filter kategori galeri">
            <button type="button" class="category-tab shrink-0 py-5 text-[13px] font-semibold text-[#777777]" data-category="all" aria-pressed="true">Semua Foto</button>
            @foreach($galleryCategories as $category)
                <button type="button" class="category-tab shrink-0 py-5 text-[13px] font-medium text-[#777777]" data-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>
            @endforeach
        </nav>

        <section class="py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="grid grid-cols-2 gap-3 md:grid-cols-12 md:gap-4">
                    @forelse($albums->filter(function ($album) { return $album->cover_image || $album->photos->isNotEmpty(); }) as $album)
                        @php
                            $img = $album->cover_image
                                ? asset('storage/'.$album->cover_image)
                                : asset('storage/'.$album->photos->first()->photo_path);
                            $albumCategory = filled($album->category) ? trim($album->category) : '';
                            $gridClass = match ($loop->index % 5) {
                                0 => 'col-span-2 md:col-span-5 md:row-span-2',
                                1 => 'col-span-1 md:col-span-3',
                                2 => 'col-span-1 md:col-span-4',
                                3 => 'col-span-1 md:col-span-4',
                                default => 'col-span-1 md:col-span-3',
                            };
                        @endphp
                        <div class="gallery-item group relative cursor-pointer {{ $gridClass }}"
                             data-category="{{ $albumCategory }}"
                             data-album-id="{{ $album->id }}"
                             data-album-title="{{ $album->title }}"
                             data-album-description="{{ $album->description }}"
                             data-photos="{{ $album->photos->map(function($photo) { return ['path' => asset('storage/'.$photo->photo_path), 'caption' => $photo->caption]; })->toJson() }}">
                            <img src="{{ $img }}" alt="{{ $album->title }}" loading="lazy" class="h-[260px] w-full object-cover md:h-[330px] {{ $loop->index % 5 === 0 ? 'md:h-[680px]' : '' }}">
                            <div class="gallery-overlay absolute inset-0 flex flex-col justify-end p-5 opacity-100 md:p-8 md:opacity-0 md:transition-opacity md:duration-500 md:group-hover:opacity-100">
                                @if($albumCategory)
                                    <span class="mb-2 text-[9px] font-semibold uppercase tracking-[0.22em] text-white/75">{{ $albumCategory }}</span>
                                @endif
                                <h4 class="text-lg font-semibold leading-tight text-white md:text-xl">{{ $album->title }}</h4>
                            </div>
                        </div>
                    @empty
                        <p class="font-bold uppercase text-gray-500">Belum ada album yang dipublikasikan.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoryLinks = document.querySelectorAll('.category-tab');

        categoryLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const category = (this.dataset.category || '').trim();

                document.querySelectorAll('.gallery-item').forEach(item => {
                    const itemCategory = (item.dataset.category || '').trim();
                    item.style.display = category === 'all' || itemCategory.toLowerCase() === category.toLowerCase() ? '' : 'none';
                });

                categoryLinks.forEach(otherLink => {
                    const isActive = (otherLink.dataset.category || '').trim().toLowerCase() === category.toLowerCase();
                    otherLink.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
            });
        });

        const modal = document.getElementById('album-modal');
        const modalImg = document.getElementById('modal-image-display');
        const closeBtn = document.getElementById('close-modal-btn');
        const prevBtn = document.getElementById('prev-photo-btn');
        const nextBtn = document.getElementById('next-photo-btn');
        let albumData = [];
        let activeIndex = 0;

        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', function() {
                albumData = JSON.parse(this.dataset.photos || '[]');
                if (albumData.length === 0) return;

                activeIndex = 0;
                document.getElementById('modal-album-title').textContent = this.dataset.albumTitle;
                document.getElementById('modal-album-description').textContent = this.dataset.albumDescription;
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.add('opacity-100');
                    renderPhoto();
                }, 10);
                document.body.style.overflow = 'hidden';
            });
        });

        function renderPhoto() {
            const photo = albumData[activeIndex];
            modalImg.classList.remove('scale-100', 'opacity-100');
            modalImg.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modalImg.src = photo.path;
                document.getElementById('current-photo-num').textContent = activeIndex + 1;
                document.getElementById('total-photos-num').textContent = albumData.length;
                document.querySelector('#modal-caption-area p').textContent = photo.caption || '';
                modalImg.onload = () => {
                    modalImg.classList.remove('scale-95', 'opacity-0');
                    modalImg.classList.add('scale-100', 'opacity-100');
                };
                prevBtn.disabled = activeIndex === 0;
                nextBtn.disabled = activeIndex === albumData.length - 1;
            }, 200);
        }

        function closeAlbum() {
            modal.classList.remove('opacity-100');
            setTimeout(() => {
                modal.classList.add('hidden');
                modalImg.src = '';
                document.body.style.overflow = '';
            }, 300);
        }

        closeBtn?.addEventListener('click', closeAlbum);
        nextBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (activeIndex < albumData.length - 1) { activeIndex++; renderPhoto(); }
        });
        prevBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (activeIndex > 0) { activeIndex--; renderPhoto(); }
        });
        document.addEventListener('keydown', (e) => {
            if (modal?.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeAlbum();
            if (e.key === 'ArrowRight') nextBtn?.click();
            if (e.key === 'ArrowLeft') prevBtn?.click();
        });
    });
    </script>

    <div id="album-modal" class="fixed inset-0 z-100 hidden opacity-0 transition-all duration-300 ease-in-out">
        <div class="absolute inset-0 bg-[#252525]/95"></div>
        <div class="relative flex h-full w-full flex-col">
            <div class="relative z-10 flex items-center justify-between px-6 py-6 lg:px-12">
                <div class="pointer-events-auto border-l border-white/30 px-5 py-2">
                    <h3 id="modal-album-title" class="text-lg font-black uppercase leading-none tracking-wider text-white lg:text-xl"></h3>
                    <p id="modal-album-description" class="mt-1 max-w-[200px] truncate text-[10px] text-white/60 lg:max-w-md lg:text-xs"></p>
                </div>
                <button id="close-modal-btn" type="button" class="pointer-events-auto flex h-12 w-12 items-center justify-center rounded-full bg-white text-black transition-all duration-300 lg:h-14 lg:w-14" aria-label="Tutup">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="relative flex flex-1 items-center justify-center overflow-hidden p-4 lg:p-10">
                <button id="prev-photo-btn" type="button" class="absolute left-4 z-20 flex h-14 w-14 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white lg:left-10 disabled:hidden"><span>←</span></button>
                <div class="relative flex h-full w-full max-w-7xl flex-col items-center justify-center">
                    <img id="modal-image-display" src="" alt="" class="max-h-full max-w-full scale-95 object-contain opacity-0 shadow-2xl transition-all duration-500">
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full border border-white/10 bg-black/50 px-4 py-1.5 text-[10px] font-black uppercase tracking-widest text-white">
                        <span id="current-photo-num">1</span> / <span id="total-photos-num">1</span>
                    </div>
                </div>
                <button id="next-photo-btn" type="button" class="absolute right-4 z-20 flex h-14 w-14 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white lg:right-10 disabled:hidden"><span>→</span></button>
            </div>
            <div id="modal-caption-area" class="relative z-10 px-6 py-10 text-center lg:px-20"><p class="mx-auto max-w-3xl text-sm italic text-white/80 lg:text-base"></p></div>
        </div>
    </div>

</body>
</html>

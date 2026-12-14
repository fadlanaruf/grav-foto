<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Reservasi — Gravity Photography</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; --soft:#F5F5F5; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; }
        .font-editorial { font-family:'Playfair Display',serif; }
        .booking-input { width:100%; min-height:48px; border:1px solid var(--line); background:#fff; padding:12px 14px; outline:none; transition:border-color .2s ease, background-color .2s ease; }
        .booking-input:focus { border-color:var(--ink); }
        .booking-input.is-error { border-color:#B42318; }
        .booking-input:disabled { background:var(--soft); color:#999; }
        textarea.booking-input { resize:vertical; }
        .segment-input:checked + span { border-color:var(--ink); background:var(--ink); color:#fff; }
        .segment-input:focus-visible + span { outline:2px solid var(--ink); outline-offset:2px; }
        .radio-card-input:checked + span { border-color:var(--ink); background:var(--soft); }
        .radio-card-input:checked + span .radio-mark { border-color:var(--ink); background:var(--ink); box-shadow:inset 0 0 0 3px #fff; }
        .radio-mark { width:16px; height:16px; flex:none; border:1px solid #B7B7B7; border-radius:50%; }
        .step.is-active .step-number { background:var(--ink); border-color:var(--ink); color:#fff; }
        .step.is-complete .step-number { background:var(--muted); border-color:var(--muted); color:#fff; }
        .step.is-active .step-label, .step.is-complete .step-label { color:var(--ink); }
        .step-line { height:1px; flex:1; background:var(--line); }
    </style>
</head>
<body>
    @include('partials.header')

    @php
        $packageCategories = $packageCategories ?? collect();
        $packageSubcategories = $packages->pluck('subcategory')->filter()->map(fn ($value) => trim($value))->filter()->unique(fn ($value) => mb_strtolower($value))->sortBy(fn ($value) => mb_strtolower($value))->values();
    @endphp

    <main class="min-h-screen bg-[#F5F5F5] pt-[76px]">
        <div class="mx-auto max-w-[1180px] px-5 py-10 lg:px-8 lg:py-16">
            @if(session('success'))
                <div class="mb-6 border border-[#E5E5E5] bg-white px-5 py-4 text-sm">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="mb-6 border border-[#E5E5E5] bg-white px-5 py-4">
                    <p class="mb-2 text-sm font-semibold">Mohon perbaiki informasi berikut:</p>
                    <ul class="space-y-1 text-xs text-[#B42318]">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <header class="mb-9 max-w-3xl">
                <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Reservation</p>
                <h1 class="font-editorial text-[46px] leading-[1.05] tracking-[-0.02em] sm:text-[58px]">Buat Reservasi</h1>
                <p class="mt-4 max-w-xl text-sm leading-7 text-[#777777] sm:text-[15px]">Abadikan momen berharga Anda bersama tim profesional kami. Lengkapi tiga tahap pemesanan untuk memastikan sesi foto Anda dapat diproses.</p>
            </header>

            <nav class="mb-8 flex items-center" aria-label="Tahap reservasi">
                <a href="#section-1" class="step is-active flex items-center gap-3" data-step="1"><span class="step-number flex h-8 w-8 shrink-0 items-center justify-center border border-[#E5E5E5] text-xs font-semibold text-[#777777]">1</span><span class="step-label hidden text-xs font-semibold text-[#777777] sm:block">Pilih Paket Foto</span></a>
                <div class="step-line mx-3 sm:mx-5"></div>
                <a href="#section-2" class="step flex items-center gap-3" data-step="2"><span class="step-number flex h-8 w-8 shrink-0 items-center justify-center border border-[#E5E5E5] text-xs font-semibold text-[#777777]">2</span><span class="step-label hidden text-xs font-semibold text-[#777777] sm:block">Detail Pemesanan</span></a>
                <div class="step-line mx-3 sm:mx-5"></div>
                <a href="#section-3" class="step flex items-center gap-3" data-step="3"><span class="step-number flex h-8 w-8 shrink-0 items-center justify-center border border-[#E5E5E5] text-xs font-semibold text-[#777777]">3</span><span class="step-label hidden text-xs font-semibold text-[#777777] sm:block">Metode Pembayaran</span></a>
            </nav>

            <form id="reservation-form" action="{{ route('reservations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                    <div class="space-y-6">
                        <section id="section-1" class="border border-[#E5E5E5] bg-white p-6 md:p-8">
                            <div class="mb-7 flex items-start gap-4 border-b border-[#E5E5E5] pb-6">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center bg-[#252525] text-xs font-semibold text-white">01</span>
                                <div><h2 class="text-lg font-semibold">Pilih Paket Foto</h2><p class="mt-1 text-sm text-[#777777]">Pilih kategori dan layanan sesuai kebutuhan sesi Anda.</p></div>
                            </div>

                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label for="category_filter" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Kategori <span class="text-[#B42318]">*</span></label>
                                    <select id="category_filter" name="category_filter" required class="booking-input {{ $errors->has('category_filter') ? 'is-error' : '' }}">
                                        <option value="">Pilih Kategori</option>
                                        @forelse($packageCategories as $category)
                                            <option value="{{ $category }}" {{ old('category_filter', request('category')) == $category ? 'selected' : '' }}>{{ ucwords(str_replace(['-', '_'], ' ', $category)) }}</option>
                                        @empty
                                            <option value="" disabled>Belum ada kategori paket</option>
                                        @endforelse
                                    </select>
                                </div>

                                <div id="location_filter_container">
                                    <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Lokasi Sesi</p>
                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                                        <label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="location_filter" value="all" {{ old('location_filter', 'all') === 'all' ? 'checked' : '' }}><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-2 text-xs font-semibold text-[#777777]">Semua</span></label>
                                        <label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="location_filter" value="indoor" {{ old('location_filter') === 'indoor' ? 'checked' : '' }}><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-2 text-xs font-semibold text-[#777777]">Indoor</span></label>
                                        <label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="location_filter" value="outdoor" {{ old('location_filter') === 'outdoor' ? 'checked' : '' }}><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-2 text-xs font-semibold text-[#777777]">Outdoor</span></label>
                                    </div>
                                </div>
                            </div>

                            <div id="wedding_subcategory" class="mt-5 hidden">
                                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Jenis Acara Wedding <span class="text-[#B42318]">*</span></p>
                                <div class="grid gap-2 sm:grid-cols-3">
                                    @forelse($packageSubcategories as $subcategory)
                                        <label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="subcategory" value="{{ $subcategory }}" {{ old('subcategory') === $subcategory ? 'checked' : '' }}><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-3 text-xs font-semibold text-[#777777]">{{ ucwords(str_replace(['-', '_'], ' ', $subcategory)) }}</span></label>
                                    @empty
                                        <p class="text-sm text-[#777777]">Belum ada subkategori wedding tersedia.</p>
                                    @endforelse
                                </div>
                                @error('subcategory')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                            </div>

                            <div id="indoor_studio_option" class="mt-5 hidden">
                                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Foto di Studio?</p>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="is_studio" value="1" {{ old('is_studio') === '1' ? 'checked' : '' }}><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-3 text-xs font-semibold text-[#777777]">Ya, di Studio</span></label>
                                    <label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="is_studio" value="0" {{ old('is_studio', '0') === '0' ? 'checked' : '' }}><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-3 text-xs font-semibold text-[#777777]">Tidak, Lokasi Luar</span></label>
                                </div>
                                @error('is_studio')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                            </div>

                            <div class="mt-5">
                                <label for="photo_package_id" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Layanan Tersedia <span class="text-[#B42318]">*</span></label>
                                <select id="photo_package_id" name="photo_package_id" required disabled class="booking-input {{ $errors->has('photo_package_id') ? 'is-error' : '' }}">
                                    <option value="">Pilih kategori terlebih dahulu</option>
                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}" data-category="{{ $package->category ?: '' }}" data-location="{{ $package->location ?: '' }}" data-subcategory="{{ $package->subcategory ?: '' }}" data-name="{{ $package->name }}" data-price="{{ $package->price }}" data-duration="{{ $package->duration_minutes }}" data-description="{{ $package->description }}" {{ old('photo_package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }} — Rp {{ number_format($package->price, 0, ',', '.') }}{{ $package->duration_minutes ? ' · '.$package->duration_minutes.' menit' : '' }}</option>
                                    @endforeach
                                </select>
                                <p id="package_empty_state" class="mt-3 hidden border border-[#E5E5E5] bg-[#F5F5F5] px-4 py-3 text-xs text-[#777777]">Tidak ada layanan untuk kombinasi kategori dan lokasi ini.</p>
                                @if($packages->isEmpty())<p class="mt-3 border border-[#E5E5E5] bg-[#F5F5F5] px-4 py-3 text-xs text-[#777777]">Belum ada paket foto aktif yang tersedia.</p>@endif
                                @error('photo_package_id')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                            </div>
                        </section>

                        <section id="section-2" class="border border-[#E5E5E5] bg-white p-6 md:p-8">
                            <div class="mb-7 flex items-start gap-4 border-b border-[#E5E5E5] pb-6">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center bg-[#252525] text-xs font-semibold text-white">02</span>
                                <div><h2 class="text-lg font-semibold">Detail Pemesanan</h2><p class="mt-1 text-sm text-[#777777]">Masukkan identitas dan jadwal sesi foto Anda.</p></div>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div class="md:col-span-2"><label for="name" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Nama Lengkap <span class="text-[#B42318]">*</span></label><input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama lengkap Anda" class="booking-input {{ $errors->has('name') ? 'is-error' : '' }}">@error('name')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                                <div><label for="phone" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">WhatsApp <span class="text-[#B42318]">*</span></label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" placeholder="0812xxxx" class="booking-input {{ $errors->has('phone') ? 'is-error' : '' }}">@error('phone')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                                <div><label for="number_of_people" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Peserta <span class="text-[#B42318]">*</span></label><div class="flex border border-[#E5E5E5]"><button type="button" id="people-minus" class="w-12 shrink-0 border-r border-[#E5E5E5] text-lg" aria-label="Kurangi peserta">−</button><input id="number_of_people" name="number_of_people" type="number" min="1" value="{{ old('number_of_people', 1) }}" required class="booking-input border-0 text-center"><button type="button" id="people-plus" class="w-12 shrink-0 border-l border-[#E5E5E5] text-lg" aria-label="Tambah peserta">+</button></div>@error('number_of_people')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                                <div><label for="photo_date" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Tanggal Sesi <span class="text-[#B42318]">*</span></label><input id="photo_date" name="photo_date" type="date" value="{{ old('photo_date', request('photo_date')) }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="booking-input {{ $errors->has('photo_date') ? 'is-error' : '' }}">@error('photo_date')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                                <div><label for="photo_time" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Jam Sesi <span class="text-[#B42318]">*</span></label><input id="photo_time" name="photo_time" type="time" value="{{ old('photo_time', request('photo_time')) }}" required class="booking-input {{ $errors->has('photo_time') ? 'is-error' : '' }}">@error('photo_time')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                                <div id="address_container" class="md:col-span-2"><label for="address" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Lokasi Sesi / Alamat Domisili <span id="address_required_mark" class="text-[#B42318]">*</span></label><textarea id="address" name="address" rows="3" required placeholder="Alamat lengkap lokasi sesi..." class="booking-input {{ $errors->has('address') ? 'is-error' : '' }}">{{ old('address') }}</textarea>@error('address')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                            </div>
                        </section>

                        <section id="section-3" class="border border-[#E5E5E5] bg-white p-6 md:p-8">
                            <div class="mb-7 flex items-start gap-4 border-b border-[#E5E5E5] pb-6"><span class="flex h-9 w-9 shrink-0 items-center justify-center bg-[#252525] text-xs font-semibold text-white">03</span><div><h2 class="text-lg font-semibold">Metode Pembayaran</h2><p class="mt-1 text-sm text-[#777777]">Pilih metode dan tipe pembayaran reservasi.</p></div></div>
                            <div><p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Metode <span class="text-[#B42318]">*</span></p><div class="grid gap-3 sm:grid-cols-2">
                                @foreach($paymentMethods as $key=>$label)
                                    <label class="cursor-pointer"><input class="radio-card-input sr-only" type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method') === $key ? 'checked' : '' }} required><span class="flex min-h-20 items-center gap-3 border border-[#E5E5E5] p-4 text-sm font-semibold"><i class="radio-mark"></i><span>{{ $label }}</span></span></label>
                                @endforeach
                            </div>@error('payment_method')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>

                            <div id="bank_info" class="mt-5 hidden border-l-2 border-[#252525] bg-[#F5F5F5] px-5 py-4"><p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">Transfer Bank BNI</p><p class="mt-2 text-base font-semibold">1134620469</p></div>

                            <div class="mt-6"><p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Tipe Pembayaran <span class="text-[#B42318]">*</span></p><div class="grid gap-2 sm:grid-cols-2">
                                @foreach(['dp'=>'DP (Down Payment)','lunas'=>'Lunas'] as $value=>$label)<label class="cursor-pointer"><input class="segment-input sr-only" type="radio" name="payment_type" value="{{ $value }}" {{ old('payment_type') === $value ? 'checked' : '' }} required><span class="flex min-h-12 items-center justify-center border border-[#E5E5E5] px-3 text-xs font-semibold text-[#777777]">{{ $label }}</span></label>@endforeach
                            </div>@error('payment_type')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>

                            <div id="proof_container" class="mt-6"><label for="proof_of_payment" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Bukti Transfer (Opsional)</label><div id="upload_area" class="relative border border-dashed border-[#CFCFCF] bg-[#FAFAFA] px-5 py-7 text-center"><input id="proof_of_payment" name="proof_of_payment" type="file" accept="image/jpeg,image/png,image/jpg,image/gif" class="absolute inset-0 h-full w-full cursor-pointer opacity-0"><svg class="mx-auto h-7 w-7 text-[#777777]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M12 16V4m0 0L7 9m5-5l5 5M5 20h14"/></svg><p class="mt-3 text-sm font-semibold">Unggah Bukti Transfer</p><p class="mt-1 text-xs text-[#777777]">JPEG, PNG, JPG, atau GIF · Maks. 2 MB</p></div><div id="file_preview" class="mt-3 hidden items-center gap-4 border border-[#E5E5E5] p-3"><img id="file_preview_image" src="" alt="Pratinjau bukti transfer" class="h-16 w-16 object-cover"><div class="min-w-0 flex-1"><p id="file_preview_name" class="truncate text-sm font-semibold"></p><p class="mt-1 text-xs text-[#777777]">Berkas siap diunggah</p></div><button type="button" id="remove_file" class="px-3 py-2 text-xs font-semibold text-[#777777]">Hapus</button></div>@error('proof_of_payment')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>

                            <div class="mt-6"><label for="notes" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Catatan Tambahan</label><textarea id="notes" name="notes" rows="4" placeholder="Tambahkan informasi atau permintaan khusus untuk sesi foto Anda..." class="booking-input {{ $errors->has('notes') ? 'is-error' : '' }}">{{ old('notes') }}</textarea>@error('notes')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror</div>
                        </section>
                    </div>

                    <aside class="lg:sticky lg:top-24">
                        <div class="border border-[#E5E5E5] bg-white"><div class="border-b border-[#E5E5E5] px-6 py-5"><p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Ringkasan Reservasi</p></div><dl class="space-y-4 px-6 py-6 text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Kategori</dt><dd id="summary-category" class="text-right font-semibold">Belum dipilih</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Layanan</dt><dd id="summary-service" class="max-w-[170px] text-right font-semibold">Belum dipilih</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Lokasi</dt><dd id="summary-location" class="text-right font-semibold">Semua</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Tanggal</dt><dd id="summary-date" class="text-right font-semibold">Belum dipilih</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Jam</dt><dd id="summary-time" class="text-right font-semibold">Belum dipilih</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Peserta</dt><dd id="summary-people" class="text-right font-semibold">1 Orang</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Durasi</dt><dd id="summary-duration" class="text-right font-semibold">—</dd></div>
                            <div id="summary-description-wrap" class="hidden border-t border-[#E5E5E5] pt-4"><dt class="text-[#777777]">Deskripsi</dt><dd id="summary-description" class="mt-2 text-xs leading-5 text-[#777777]"></dd></div>
                            <div class="mt-5 border-t border-[#E5E5E5] pt-5"><dt class="text-[#777777]">Total Paket</dt><dd id="summary-price" class="mt-2 text-[22px] font-semibold">—</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-[#777777]">Pembayaran</dt><dd id="summary-payment" class="text-right font-semibold">Belum dipilih</dd></div>
                        </dl></div>
                        <div class="mt-4 hidden flex-col gap-3 lg:flex"><button type="submit" data-submit-button class="w-full bg-[#252525] px-6 py-4 text-[13px] font-semibold text-white transition hover:bg-[#111111] disabled:opacity-70">Konfirmasi Reservasi</button><a href="{{ route('dashboard') }}" class="border border-[#E5E5E5] bg-white px-6 py-4 text-center text-[13px] font-semibold text-[#777777] hover:border-[#252525] hover:text-[#252525]">Batal</a></div>
                    </aside>

                    <div class="flex flex-col-reverse gap-3 lg:hidden"><a href="{{ route('dashboard') }}" class="border border-[#E5E5E5] bg-white px-6 py-4 text-center text-[13px] font-semibold text-[#777777]">Batal</a><button type="submit" data-submit-button class="w-full bg-[#252525] px-6 py-4 text-[13px] font-semibold text-white disabled:opacity-70">Konfirmasi Reservasi</button></div>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const cat = document.getElementById('category_filter');
        const pkg = document.getElementById('photo_package_id');
        const locs = document.querySelectorAll('input[name="location_filter"]');
        const subcats = document.querySelectorAll('input[name="subcategory"]');
        const studios = document.querySelectorAll('input[name="is_studio"]');
        const addressContainer = document.getElementById('address_container');
        const addressInput = document.getElementById('address');

        const selectedRadio = (selector) => document.querySelector(selector + ':checked');
        const formatRupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

        function updateConditionalUI() {
            const category = cat?.value || '';
            const isWedding = category.toLowerCase() === 'wedding';
            const location = selectedRadio('input[name="location_filter"]')?.value || 'all';
            const isStudio = selectedRadio('input[name="is_studio"]')?.value === '1';

            document.getElementById('location_filter_container').classList.toggle('hidden', isWedding);
            document.getElementById('wedding_subcategory').classList.toggle('hidden', !isWedding);
            document.getElementById('indoor_studio_option').classList.toggle('hidden', isWedding || location !== 'indoor');

            const hideAddress = !isWedding && location === 'indoor' && isStudio;
            addressContainer.classList.toggle('hidden', hideAddress);
            addressInput.required = !hideAddress;
            document.getElementById('address_required_mark').classList.toggle('hidden', hideAddress);

            if (isWedding && !selectedRadio('input[name="subcategory"]')) subcats[0]?.click();
        }

        function runPackageFilter() {
            const category = cat?.value || '';
            const isWedding = category.toLowerCase() === 'wedding';
            const location = selectedRadio('input[name="location_filter"]')?.value || 'all';
            const subcategory = selectedRadio('input[name="subcategory"]')?.value || null;
            let hasMatch = false;

            pkg.disabled = !category;
            pkg.options[0].textContent = category ? 'Pilih layanan' : 'Pilih kategori terlebih dahulu';

            Array.from(pkg.options).forEach((option, index) => {
                if (index === 0) return;
                const matchCategory = (option.dataset.category || '').toLowerCase() === category.toLowerCase();
                const matchLocation = isWedding || location === 'all' || (option.dataset.location || '').toLowerCase() === location.toLowerCase();
                const matchSub = !isWedding || (option.dataset.subcategory || '').toLowerCase() === (subcategory || '').toLowerCase();
                const match = matchCategory && matchLocation && matchSub;
                option.hidden = !match;
                option.disabled = !match;
                option.style.display = match ? '' : 'none';
                if (match) hasMatch = true;
            });

            const selected = pkg.options[pkg.selectedIndex];
            if (!category || !hasMatch || (selected && selected !== pkg.options[0] && selected.disabled)) pkg.value = '';

            const emptyState = document.getElementById('package_empty_state');
            if (emptyState) emptyState.classList.toggle('hidden', !category || hasMatch);
            updateSummary();
        }

        function updateSummary() {
            const option = pkg.options[pkg.selectedIndex];
            const location = selectedRadio('input[name="location_filter"]')?.value || 'all';
            const paymentMethod = selectedRadio('input[name="payment_method"]');
            const paymentType = selectedRadio('input[name="payment_type"]')?.value;

            document.getElementById('summary-category').textContent = cat.value ? cat.options[cat.selectedIndex].textContent : 'Belum dipilih';
            document.getElementById('summary-location').textContent = cat.value.toLowerCase() === 'wedding' ? 'Sesuai paket' : (location === 'all' ? 'Semua' : location.charAt(0).toUpperCase() + location.slice(1));
            document.getElementById('summary-service').textContent = option?.value ? (option.dataset.name || option.textContent) : 'Belum dipilih';
            document.getElementById('summary-price').textContent = option?.value ? formatRupiah(option.dataset.price) : '—';
            document.getElementById('summary-duration').textContent = option?.value && option.dataset.duration ? option.dataset.duration + ' menit' : '—';

            const description = option?.value ? (option.dataset.description || '') : '';
            document.getElementById('summary-description').textContent = description;
            document.getElementById('summary-description-wrap').classList.toggle('hidden', !description);

            const dateValue = document.getElementById('photo_date').value;
            document.getElementById('summary-date').textContent = dateValue ? new Date(dateValue + 'T00:00:00').toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'}) : 'Belum dipilih';
            document.getElementById('summary-time').textContent = document.getElementById('photo_time').value || 'Belum dipilih';
            document.getElementById('summary-people').textContent = (document.getElementById('number_of_people').value || 1) + ' Orang';

            let paymentText = 'Belum dipilih';
            if (paymentMethod) {
                paymentText = paymentMethod.value === 'bank_transfer' ? 'Transfer BNI' : 'Tunai';
                if (paymentType) paymentText += ' · ' + (paymentType === 'dp' ? 'DP' : 'Lunas');
            }
            document.getElementById('summary-payment').textContent = paymentText;

            document.getElementById('bank_info').classList.toggle('hidden', paymentMethod?.value !== 'bank_transfer');
            document.getElementById('proof_container').classList.toggle('hidden', paymentMethod?.value === 'cash');

            const steps = document.querySelectorAll('.step');
            steps.forEach((step) => step.classList.remove('is-active', 'is-complete'));
            if (pkg.value && document.getElementById('name').value && document.getElementById('photo_date').value) {
                steps[0].classList.add('is-complete'); steps[1].classList.add('is-complete');
                if (paymentMethod) steps[2].classList.add('is-active');
            } else if (pkg.value) {
                steps[0].classList.add('is-complete'); steps[1].classList.add('is-active');
            } else {
                steps[0].classList.add('is-active');
            }
        }

        cat.addEventListener('change', () => { updateConditionalUI(); runPackageFilter(); });
        locs.forEach((radio) => radio.addEventListener('change', () => { updateConditionalUI(); runPackageFilter(); }));
        subcats.forEach((radio) => radio.addEventListener('change', runPackageFilter));
        studios.forEach((radio) => radio.addEventListener('change', () => { updateConditionalUI(); updateSummary(); }));
        pkg.addEventListener('change', updateSummary);

        ['photo_date','photo_time','number_of_people','name'].forEach((id) => document.getElementById(id).addEventListener('input', updateSummary));
        document.querySelectorAll('input[name="payment_method"], input[name="payment_type"]').forEach((radio) => radio.addEventListener('change', updateSummary));

        document.getElementById('people-minus').addEventListener('click', () => { const input = document.getElementById('number_of_people'); input.value = Math.max(1, (parseInt(input.value, 10) || 1) - 1); updateSummary(); });
        document.getElementById('people-plus').addEventListener('click', () => { const input = document.getElementById('number_of_people'); input.value = (parseInt(input.value, 10) || 0) + 1; updateSummary(); });

        const proofInput = document.getElementById('proof_of_payment');
        const preview = document.getElementById('file_preview');
        const uploadArea = document.getElementById('upload_area');
        proofInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('file_preview_name').textContent = file.name;
            const reader = new FileReader();
            reader.onload = (event) => { document.getElementById('file_preview_image').src = event.target.result; preview.classList.remove('hidden'); preview.classList.add('flex'); uploadArea.classList.add('hidden'); };
            reader.readAsDataURL(file);
        });
        document.getElementById('remove_file').addEventListener('click', () => { proofInput.value = ''; preview.classList.add('hidden'); preview.classList.remove('flex'); uploadArea.classList.remove('hidden'); });

        document.getElementById('reservation-form').addEventListener('submit', function () {
            document.querySelectorAll('[data-submit-button]').forEach((button) => { button.disabled = true; button.textContent = 'Memproses Reservasi...'; });
        });

        const urlPackageId = new URLSearchParams(window.location.search).get('photo_package_id');
        if (urlPackageId) {
            const option = pkg.querySelector(`option[value="${urlPackageId}"]`);
            if (option) {
                cat.value = option.dataset.category;
                if (option.dataset.category.toLowerCase() === 'wedding' && option.dataset.subcategory) {
                    document.querySelector(`input[name="subcategory"][value="${option.dataset.subcategory}"]`)?.click();
                } else {
                    document.querySelector(`input[name="location_filter"][value="${option.dataset.location}"]`)?.click();
                }
                updateConditionalUI(); runPackageFilter(); pkg.value = urlPackageId;
            }
        } else {
            const oldPackageId = '{{ old('photo_package_id') }}';
            if (oldPackageId) {
                const option = pkg.querySelector(`option[value="${oldPackageId}"]`);
                if (option) {
                    cat.value = option.dataset.category;
                    updateConditionalUI(); runPackageFilter(); pkg.value = oldPackageId;
                }
            }
        }

        updateConditionalUI();
        runPackageFilter();
        updateSummary();
    });
</script>
</body>
</html>

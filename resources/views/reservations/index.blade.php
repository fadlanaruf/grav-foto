<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Reservasi — Gravity Photography</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; --soft:#F5F5F5; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; }
        .font-editorial { font-family:'Playfair Display',serif; }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="min-h-screen bg-[#F5F5F5] pt-[76px]">
        <div class="mx-auto max-w-[1180px] px-5 py-10 lg:px-8 lg:py-16">
            <header class="mb-9 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Member Area</p>
                    <h1 class="font-editorial text-[46px] leading-[1.05] tracking-[-0.02em] sm:text-[58px]">Riwayat Reservasi</h1>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-[#777777]">Pantau paket, jadwal, pembayaran, dan status pemesanan sesi foto Anda.</p>
                </div>
                <a href="{{ route('reservations.create') }}" class="inline-flex min-h-12 items-center justify-center gap-3 bg-[#252525] px-6 text-[13px] font-semibold text-white transition hover:bg-[#111111]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14M5 12h14"/></svg>
                    Booking Sesi Baru
                </a>
            </header>

            @if(session('success'))
                <div class="mb-6 border border-[#E5E5E5] bg-white px-5 py-4 text-sm text-[#252525]">
                    {{ session('success') }}
                </div>
            @endif

            @if($reservations->isEmpty())
                <section class="border border-[#E5E5E5] bg-white px-6 py-16 text-center md:px-10">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center border border-[#E5E5E5] bg-[#F5F5F5]">
                        <svg class="h-7 w-7 text-[#777777]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zm-2-9h18"/></svg>
                    </div>
                    <h2 class="mt-6 text-xl font-semibold">Belum ada reservasi</h2>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#777777]">Anda belum memiliki riwayat pemesanan sesi foto. Buat reservasi pertama Anda untuk memulai.</p>
                    <a href="{{ route('reservations.create') }}" class="mt-7 inline-flex min-h-12 items-center justify-center bg-[#252525] px-7 text-[13px] font-semibold text-white transition hover:bg-[#111111]">Buat Reservasi Pertama</a>
                </section>
            @else
                <div class="space-y-4">
                    @foreach($reservations as $reservation)
                        @php
                            $paymentLabel = match($reservation->payment_status) {
                                'paid' => 'Lunas',
                                'cancelled' => 'Dibatalkan',
                                default => 'Menunggu',
                            };
                            $locationLabel = $reservation->address
                                ? ($reservation->photoPackage->location === 'outdoor' ? 'Outdoor' : 'Indoor / Lokasi')
                                : (($reservation->is_studio === true || $reservation->is_studio === 1) ? 'Indoor — Studio' : ($reservation->photoPackage->location ? ucfirst($reservation->photoPackage->location) : 'Lokasi belum ditentukan'));
                        @endphp

                        <article class="border border-[#E5E5E5] bg-white">
                            <div class="flex flex-col gap-5 border-b border-[#E5E5E5] px-5 py-5 md:flex-row md:items-center md:justify-between md:px-7">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#777777]">Kode Reservasi</p>
                                    <p class="mt-1 font-mono text-sm font-semibold text-[#252525]">{{ $reservation->reservation_code }}</p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex min-h-8 items-center border border-[#E5E5E5] bg-[#F5F5F5] px-3 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#252525]">
                                        {{ $reservation->reservationStatus->name }}
                                    </span>
                                    <span class="inline-flex min-h-8 items-center border border-[#E5E5E5] px-3 text-[10px] font-semibold uppercase tracking-[0.12em] {{ $reservation->payment_status === 'paid' ? 'bg-[#252525] text-white' : 'bg-white text-[#777777]' }}">
                                        {{ $paymentLabel }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid gap-7 px-5 py-6 md:px-7 lg:grid-cols-[minmax(0,1fr)_220px]">
                                <div>
                                    <div class="mb-6">
                                        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">Paket Layanan</p>
                                        <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                            <h2 class="font-editorial text-[28px] leading-tight">{{ $reservation->photoPackage->name }}</h2>
                                            @if($reservation->photoPackage->category)
                                                <span class="text-xs font-semibold uppercase tracking-[0.12em] text-[#777777]">{{ $reservation->photoPackage->category }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                                        <div>
                                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Tanggal & Jam</dt>
                                            <dd class="mt-2 text-sm font-semibold">{{ $reservation->photo_date->format('d M Y') }}</dd>
                                            <dd class="mt-1 text-xs text-[#777777]">{{ date('H:i', strtotime($reservation->photo_time)) }} WIB</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Lokasi Sesi</dt>
                                            <dd class="mt-2 text-sm font-semibold">{{ $locationLabel }}</dd>
                                            @if($reservation->address)
                                                <dd class="mt-1 line-clamp-2 text-xs leading-5 text-[#777777]">{{ $reservation->address }}</dd>
                                            @endif
                                        </div>
                                        <div>
                                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Peserta</dt>
                                            <dd class="mt-2 text-sm font-semibold">{{ $reservation->number_of_people }} Orang</dd>
                                            <dd class="mt-1 text-xs text-[#777777]">Atas nama {{ $reservation->name }}</dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="flex flex-col justify-between border-t border-[#E5E5E5] pt-5 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Total Pembayaran</p>
                                        <p class="mt-2 text-[22px] font-semibold">Rp {{ number_format($reservation->payment_amount, 0, ',', '.') }}</p>
                                        <p class="mt-2 text-xs text-[#777777]">{{ $reservation->payment_type === 'dp' ? 'DP (Down Payment)' : 'Lunas' }}</p>
                                    </div>
                                    <a href="{{ route('reservations.show', $reservation) }}" class="mt-6 inline-flex min-h-12 items-center justify-between border border-[#252525] px-4 text-[13px] font-semibold transition hover:bg-[#252525] hover:text-white">
                                        Lihat Detail
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-5-5l5 5-5 5"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="mt-10 text-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#777777] transition hover:text-[#252525]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M19 12H5m6-6l-6 6 6 6"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>
</body>
</html>

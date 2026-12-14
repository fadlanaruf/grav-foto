<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Reservasi — Gravity Photography</title>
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
            <div class="mb-7 flex items-center justify-between gap-4">
                <a href="{{ route('reservations.index') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#777777] transition hover:text-[#252525]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M19 12H5m6-6l-6 6 6 6"/></svg>
                    Kembali ke Riwayat
                </a>
                <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#777777]">ID: #{{ $reservation->id }}</span>
            </div>

            @if(session('success'))
                <div class="mb-6 border border-[#E5E5E5] bg-white px-5 py-4 text-sm text-[#252525]">{{ session('success') }}</div>
            @endif

            @php
                $locationLabel = $reservation->address
                    ? (($reservation->photoPackage->location === 'outdoor') ? 'Outdoor' : 'Indoor / Lokasi')
                    : (($reservation->is_studio === true || $reservation->is_studio === 1) ? 'Indoor — Studio' : (filled($reservation->photoPackage->location) ? ucfirst($reservation->photoPackage->location) : 'Lokasi belum ditentukan'));
                $paymentLabel = match($reservation->payment_status) {
                    'paid' => 'Lunas',
                    'cancelled' => 'Dibatalkan',
                    default => 'Menunggu',
                };
            @endphp

            <article class="border border-[#E5E5E5] bg-white">
                <div class="flex flex-col gap-5 border-b border-[#E5E5E5] px-6 py-7 md:flex-row md:items-center md:justify-between md:px-10">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#777777]">Kode Reservasi</p>
                        <h1 class="mt-2 font-mono text-[28px] font-semibold tracking-tight sm:text-[36px]">{{ $reservation->reservation_code }}</h1>
                        <p class="mt-2 text-xs text-[#777777]">Dipesan pada {{ $reservation->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2 md:justify-end">
                        <span class="inline-flex min-h-9 items-center border border-[#E5E5E5] bg-[#F5F5F5] px-4 text-[10px] font-semibold uppercase tracking-[0.12em]">{{ $reservation->reservationStatus->name }}</span>
                        <span class="inline-flex min-h-9 items-center border border-[#252525] {{ $reservation->payment_status === 'paid' ? 'bg-[#252525] text-white' : 'bg-white text-[#777777]' }} px-4 text-[10px] font-semibold uppercase tracking-[0.12em]">{{ $paymentLabel }}</span>
                    </div>
                </div>

                @if($reservation->approved_at)
                    <div class="border-b border-[#E5E5E5] bg-[#F5F5F5] px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-[0.14em] md:px-10">Pemesanan dikonfirmasi admin</div>
                @else
                    <div class="border-b border-[#E5E5E5] bg-white px-6 py-4 text-center text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777] md:px-10">Menunggu verifikasi pembayaran</div>
                @endif

                <div class="grid gap-8 p-6 md:p-10 lg:grid-cols-[minmax(0,1fr)_minmax(280px,0.75fr)]">
                    <div class="space-y-8">
                        <section>
                            <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#777777]">Data Pemesan</p>
                            <h2 class="text-xl font-semibold">{{ $reservation->name }}</h2>
                            <p class="mt-3 text-sm text-[#777777]">{{ $reservation->phone }}</p>
                            @if($reservation->address)
                                <p class="mt-3 max-w-xl text-sm leading-6 text-[#777777]">{{ $reservation->address }}</p>
                            @else
                                <p class="mt-3 max-w-xl border border-dashed border-[#E5E5E5] bg-[#F5F5F5] px-4 py-3 text-xs leading-5 text-[#777777]">Sesi foto dilakukan di studio (Gravity Studio Central).</p>
                            @endif
                        </section>

                        <section class="border-t border-[#E5E5E5] pt-8">
                            <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#777777]">Catatan Khusus</p>
                            <p class="border-l-2 border-[#252525] pl-4 text-sm leading-7 text-[#777777]">{{ $reservation->notes ?: 'Customer tidak menyertakan catatan tambahan.' }}</p>
                        </section>

                        @if($reservation->proof_of_payment)
                            <section class="border-t border-[#E5E5E5] pt-8">
                                <a href="{{ asset('storage/' . $reservation->proof_of_payment) }}" target="_blank" class="inline-flex min-h-11 items-center gap-2 border border-[#E5E5E5] px-4 text-[11px] font-semibold uppercase tracking-[0.12em] transition hover:border-[#252525]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Lihat Bukti Transfer
                                </a>
                            </section>
                        @endif
                    </div>

                    <aside class="border border-[#E5E5E5] bg-[#F5F5F5] p-6">
                        <p class="mb-6 border-b border-[#E5E5E5] pb-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#777777]">Detail Paket & Waktu</p>
                        <dl class="space-y-5">
                            <div>
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Paket Layanan</dt>
                                <dd class="mt-2 text-base font-semibold">{{ $reservation->photoPackage->name }}</dd>
                                <dd class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-[#777777]">
                                    @php $cat = strtolower((string) $reservation->photoPackage->category); @endphp
                                    @if($cat === 'wedding')
                                        Wedding
                                        @switch($reservation->subcategory)
                                            @case('prewedding') — Pre-Wedding @break
                                            @case('akad') — Akad Nikah @break
                                            @case('resepsi') — Resepsi @break
                                            @default @if($reservation->subcategory) — {{ ucfirst($reservation->subcategory) }} @endif
                                        @endswitch
                                    @else
                                        {{ $reservation->photoPackage->category ?: '-' }}
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Lokasi Sesi</dt>
                                <dd class="mt-2 text-sm font-semibold">{{ $locationLabel }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Tanggal Sesi</dt>
                                <dd class="mt-2 text-sm font-semibold">{{ $reservation->photo_date->format('d F Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Waktu Pemotretan</dt>
                                <dd class="mt-2 text-sm font-semibold">{{ date('H:i', strtotime($reservation->photo_time)) }} WIB</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Jumlah Peserta</dt>
                                <dd class="mt-2 text-sm font-semibold">{{ $reservation->number_of_people }} Orang</dd>
                            </div>
                        </dl>
                    </aside>
                </div>

                <div class="grid gap-6 border-t border-[#E5E5E5] p-6 md:grid-cols-[minmax(0,1fr)_220px] md:p-10">
                    <section>
                        <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#777777]">Rincian Pembayaran</p>
                        <p class="text-[42px] leading-none font-semibold">Rp {{ number_format($reservation->payment_amount, 0, ',', '.') }}</p>
                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <div class="border border-[#E5E5E5] p-4">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Metode</p>
                                <p class="mt-2 text-sm font-semibold">@if($reservation->payment_method == 'bank_transfer') Transfer Bank BNI (No. Rek: 1134620469) @elseif($reservation->payment_method == 'cash') Tunai di Studio @else - @endif</p>
                            </div>
                            <div class="border border-[#E5E5E5] p-4">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Tipe</p>
                                <p class="mt-2 text-sm font-semibold">@if($reservation->payment_type == 'dp') DP 10% @elseif($reservation->payment_type == 'lunas') Lunas @else - @endif</p>
                            </div>
                        </div>
                    </section>

                    <section class="border border-[#E5E5E5] p-5 text-center">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Status Pembayaran</p>
                        <div class="mx-auto mt-4 flex h-16 w-16 items-center justify-center border border-[#E5E5E5] bg-[#F5F5F5]">
                            @if($reservation->payment_status === 'paid')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <svg class="h-8 w-8 text-[#777777]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <p class="mt-4 text-sm font-semibold uppercase">{{ $paymentLabel }}</p>
                    </section>
                </div>

                <footer class="flex flex-col gap-5 border-t border-[#252525] bg-[#252525] px-6 py-7 text-white md:flex-row md:items-center md:justify-between md:px-10">
                    <div>
                        <p class="text-sm font-semibold">Ada kendala atau ingin menjadwalkan ulang?</p>
                        <p class="mt-1 text-xs text-white/65">Hubungi Customer Service melalui WhatsApp.</p>
                    </div>
                    <a href="https://wa.me/6285265421321?text=Halo%20Admin%20Gravity%20Photography%2C%20saya%20ingin%20bertanya%20mengenai%20reservasi%20{{ $reservation->reservation_code }}" target="_blank" class="inline-flex min-h-12 items-center justify-center border border-white/30 px-5 text-[11px] font-semibold uppercase tracking-[0.12em] text-white transition hover:bg-white hover:text-[#252525]">Customer Care</a>
                </footer>
            </article>

            <div class="mt-10 text-center text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">
                <p>© Gravity Photography</p>
                <p class="mt-2 text-[8px] tracking-[0.18em]">Authorized Digital Receipt</p>
            </div>
        </div>
    </main>
</body>
</html>

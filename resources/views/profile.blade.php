<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — Gravity Photography</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; }
        .font-editorial { font-family:'Playfair Display',serif; }
        .profile-input { width:100%; border:1px solid var(--line); background:#fff; padding:13px 16px; outline:none; transition:border-color .2s ease; }
        .profile-input:focus { border-color:#252525; }
        .profile-input.is-error { border-color:#B42318; }
        .password-input { padding-right:48px; }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="min-h-screen bg-[#F5F5F5] pt-[76px]">
        <div class="mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-16">
            @if(session('success'))
                <div class="mb-6 border border-[#E5E5E5] bg-white px-5 py-4 text-sm text-[#252525]">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 border border-[#E5E5E5] bg-white px-5 py-4">
                    <p class="mb-2 text-sm font-semibold text-[#252525]">Mohon perbaiki kesalahan berikut:</p>
                    <ul class="space-y-1 text-sm text-[#B42318]">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
                <aside class="border border-[#E5E5E5] bg-white p-6 md:p-8 lg:min-h-[620px]">
                    <div class="flex items-center gap-4 lg:block">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center border border-[#E5E5E5] bg-[#F5F5F5] text-xl font-semibold text-[#252525] lg:h-20 lg:w-20">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="mt-0 lg:mt-5">
                            <h2 class="text-base font-semibold text-[#252525]">{{ Auth::user()->name }}</h2>
                            <p class="mt-1 break-all text-sm text-[#777777]">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    <nav class="mt-6 border-t border-[#E5E5E5] pt-5 lg:mt-10" aria-label="Navigasi profil">
                        <a href="{{ route('profile.show') }}" class="flex items-center justify-between border-l-2 border-[#252525] px-3 py-3 text-sm font-semibold text-[#252525]">
                            Profil Saya
                            <span>→</span>
                        </a>
                        <a href="{{ route('reservations.index') }}" class="mt-1 block px-3 py-3 text-sm text-[#777777] transition hover:text-[#252525]">
                            Riwayat Reservasi
                        </a>
                    </nav>

                    <a href="{{ route('dashboard') }}" class="mt-6 flex items-center gap-3 border-t border-[#E5E5E5] pt-5 text-[13px] font-semibold text-[#777777] transition hover:text-[#252525] lg:mt-10">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M19 12H5m6-6l-6 6 6 6"/></svg>
                        Kembali ke Beranda
                    </a>
                </aside>

                <section class="border border-[#E5E5E5] bg-white">
                    <div class="border-b border-[#E5E5E5] px-6 py-8 md:px-10">
                        <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Account Settings</p>
                        <h1 class="font-editorial text-[42px] leading-tight sm:text-[52px]">Profil Saya</h1>
                        <p class="mt-3 text-sm leading-6 text-[#777777]">Kelola informasi akun Anda di sini.</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="px-6 py-8 md:px-10 md:py-10">
                        @csrf
                        @method('PUT')

                        <section>
                            <h2 class="text-lg font-semibold text-[#252525]">Informasi Pribadi</h2>
                            <div class="mt-6 grid gap-5 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label for="name" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required autocomplete="name" class="profile-input {{ $errors->has('name') ? 'is-error' : '' }}">
                                    @error('name')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="email" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required autocomplete="email" class="profile-input {{ $errors->has('email') ? 'is-error' : '' }}">
                                    @error('email')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="phone" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Nomor WhatsApp</label>
                                    <input type="tel" name="phone" id="phone" value="{{ old('phone', Auth::user()->phone) }}" autocomplete="tel" placeholder="0812xxxx" class="profile-input {{ $errors->has('phone') ? 'is-error' : '' }}">
                                    @error('phone')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </section>

                        <section class="mt-10 border-t border-[#E5E5E5] pt-8">
                            <h2 class="text-lg font-semibold text-[#252525]">Ubah Password</h2>
                            <p class="mt-2 text-sm text-[#777777]">Kosongkan bagian ini jika Anda tidak ingin mengubah password.</p>

                            <div class="mt-6 grid gap-5 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label for="current_password" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Password Saat Ini</label>
                                    <div class="relative">
                                        <input type="password" name="current_password" id="current_password" autocomplete="current-password" class="profile-input password-input {{ $errors->has('current_password') ? 'is-error' : '' }}">
                                        <button type="button" data-password-toggle="current_password" class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-2 text-[11px] font-semibold text-[#777777]">Tampilkan</button>
                                    </div>
                                    @error('current_password')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="new_password" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Password Baru</label>
                                    <div class="relative">
                                        <input type="password" name="new_password" id="new_password" autocomplete="new-password" minlength="8" class="profile-input password-input {{ $errors->has('new_password') ? 'is-error' : '' }}">
                                        <button type="button" data-password-toggle="new_password" class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-2 text-[11px] font-semibold text-[#777777]">Tampilkan</button>
                                    </div>
                                    @error('new_password')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="new_password_confirmation" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Konfirmasi Password Baru</label>
                                    <div class="relative">
                                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" autocomplete="new-password" minlength="8" class="profile-input password-input">
                                        <button type="button" data-password-toggle="new_password_confirmation" class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-2 text-[11px] font-semibold text-[#777777]">Tampilkan</button>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="mt-10 flex flex-col-reverse gap-3 border-t border-[#E5E5E5] pt-6 sm:flex-row sm:justify-end">
                            <a href="{{ route('dashboard') }}" class="border border-[#E5E5E5] px-7 py-3.5 text-center text-[13px] font-semibold text-[#777777] transition hover:border-[#252525] hover:text-[#252525]">Batal</a>
                            <button type="submit" data-submit-button class="bg-[#252525] px-7 py-3.5 text-[13px] font-semibold text-white transition hover:bg-[#111111]">Simpan Perubahan</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script>
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    });
});

document.querySelector('form')?.addEventListener('submit', function () {
    const button = this.querySelector('[data-submit-button]');
    if (button) {
        button.disabled = true;
        button.textContent = 'Memproses...';
    }
});
    </script>
</body>
</html>

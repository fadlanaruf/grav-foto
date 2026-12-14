<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Gravity Photography</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#252525; --muted:#777777; --line:#E5E5E5; }
        body { font-family:'Inter',sans-serif; color:var(--ink); background:#fff; }
        .font-editorial { font-family:'Playfair Display',serif; }
        .auth-input { width:100%; border:1px solid var(--line); background:#fff; padding:13px 16px; outline:none; transition:border-color .2s ease; }
        .auth-input:focus { border-color:#252525; }
        .auth-input.is-error { border-color:#B42318; }
        .password-input { padding-right:48px; }
    </style>
</head>
<body class="min-h-screen">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="relative hidden min-h-screen overflow-hidden lg:block">
            <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=85&w=1600&auto=format&fit=crop" alt="Portrait fotografi Gravity Studio" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-[#252525]/25"></div>
            <div class="relative z-10 flex h-full flex-col justify-between p-12 text-white">
                <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Kembali ke beranda">
                    <img src="{{ asset('logo.png') }}" alt="Gravity Studio" class="h-12 w-auto brightness-0 invert">
                    <span class="text-sm font-semibold">Gravity Studio</span>
                </a>
                <div class="max-w-lg pb-8">
                    <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.24em] text-white/75">Gravity Photography</p>
                    <h1 class="font-editorial text-[64px] leading-[1.02]">Capture<br>Your Moments</h1>
                    <p class="mt-6 max-w-md text-[15px] leading-7 text-white/85">Bergabunglah bersama Gravity Studio dan abadikan momen berharga Anda.</p>
                </div>
            </div>
        </section>

        <section class="flex min-h-screen items-center px-5 py-10 sm:px-10 lg:px-16 xl:px-24">
            <div class="mx-auto w-full max-w-[440px]">
                <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3 lg:hidden" aria-label="Kembali ke beranda">
                    <img src="{{ asset('logo.png') }}" alt="Gravity Studio" class="h-11 w-auto">
                    <span class="text-sm font-semibold">Gravity Studio</span>
                </a>

                <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#777777]">Membership</p>
                <h2 class="font-editorial text-[44px] leading-tight text-[#252525] sm:text-[52px]">Create Account</h2>
                <p class="mt-3 text-sm leading-6 text-[#777777]">Buat akun untuk melakukan reservasi dan melihat riwayat pemesanan.</p>

                @if($errors->any())
                    <div class="mt-6 border border-[#E5E5E5] bg-[#FAFAFA] px-4 py-3">
                        <p class="mb-1 text-xs font-semibold text-[#252525]">Periksa kembali data Anda</p>
                        <ul class="space-y-1 text-xs text-[#B42318]">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama lengkap Anda" class="auth-input {{ $errors->has('name') ? 'is-error' : '' }}">
                        @error('name')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Nomor WhatsApp</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="0812xxxx" class="auth-input {{ $errors->has('phone') ? 'is-error' : '' }}">
                        @error('phone')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="auth-input {{ $errors->has('email') ? 'is-error' : '' }}">
                        @error('email')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#777777]">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="auth-input password-input {{ $errors->has('password') ? 'is-error' : '' }}">
                            <button type="button" data-password-toggle="password" class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-2 text-[11px] font-semibold text-[#777777]" aria-label="Tampilkan password">Tampilkan</button>
                        </div>
                        @error('password')<p class="mt-2 text-xs text-[#B42318]">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" data-submit-button class="mt-2 w-full bg-[#252525] px-6 py-4 text-[13px] font-semibold text-white transition hover:bg-[#111111]">
                        Daftar Sekarang
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-[#777777]">
                    Sudah punya akun?
                    <a href="{{ url('/login') }}" class="ml-1 font-semibold text-[#252525] underline underline-offset-4">Masuk Di Sini</a>
                </p>
            </div>
        </section>
    </main>

    <script>
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Sembunyikan' : 'Tampilkan';
        button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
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

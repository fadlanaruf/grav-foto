<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Foto - Admin</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.01em;
        }
    </style>
</head>
<body class="bg-gray-50 text-[#1F2937]">
    <div class="min-h-screen">
        @include('admin.partials.header')

        <div class="min-h-screen py-8 px-4">
            <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('admin.packages.index') }}" class="text-indigo-600 hover:text-indigo-700 font-bold flex items-center gap-2 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit Paket Foto</h1>
                    <p class="text-sm text-gray-400">Sesuaikan detail harga dan informasi paket</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Paket</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $package->name) }}" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">{{ old('description', $package->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="price_display" class="block text-sm font-bold text-gray-700 mb-2">Harga Paket</label>
                            <div class="relative flex items-center">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-400 font-bold text-sm">Rp</span>
                                </div>
                                <input type="text" id="price_display"
                                       class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none font-bold text-gray-900"
                                       placeholder="0">

                                <input type="hidden" name="price" id="price_hidden" value="{{ old('price', $package->price) }}">
                            </div>
                            <p class="mt-2 text-[10px] text-gray-400 font-medium italic">* Maksimal 8 digit angka</p>
                        </div>

                        <div>
                            <label for="duration_minutes" class="block text-sm font-bold text-gray-700 mb-2">Durasi (menit)</label>
                            <div class="relative">
                                <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $package->duration_minutes) }}" required
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">
                                <span class="absolute right-4 top-3.5 text-xs text-gray-400 font-bold">MIN</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-indigo-50/50 rounded-xl border border-indigo-100/50">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer">
                        <label for="is_active" class="ml-3 text-sm font-bold text-gray-700 cursor-pointer">Paket Aktif & Tampilkan di Katalog</label>
                    </div>

                    <div class="pt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lokasi Paket</label>
                        <div class="flex items-center gap-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="location" value="indoor" {{ old('location', $package->location ?? 'indoor') == 'indoor' ? 'checked' : '' }} class="form-radio text-indigo-600" />
                                <span class="ml-2 text-sm font-bold text-gray-700">● Indoor</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="location" value="outdoor" {{ old('location', $package->location) == 'outdoor' ? 'checked' : '' }} class="form-radio text-indigo-600" />
                                <span class="ml-2 text-sm font-bold text-gray-700">● Outdoor</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-bold text-gray-700 mb-2">Kategori Paket</label>
                        <select name="category" id="category" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">
                            <option value="">Pilih Kategori Paket</option>
                            <option value="corporate" {{ old('category', $package->category) == 'corporate' ? 'selected' : '' }}>Corporate</option>
                            <option value="ultah" {{ old('category', $package->category) == 'ultah' ? 'selected' : '' }}>Ulang Tahun</option>
                            <option value="dokumentasi" {{ old('category', $package->category) == 'dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                            <option value="lamaran" {{ old('category', $package->category) == 'lamaran' ? 'selected' : '' }}>Lamaran</option>
                            <option value="martupol" {{ old('category', $package->category) == 'martupol' ? 'selected' : '' }}>Martupol</option>
                            <option value="personal" {{ old('category', $package->category) == 'personal' ? 'selected' : '' }}>Personal</option>
                            <option value="keluarga" {{ old('category', $package->category) == 'keluarga' ? 'selected' : '' }}>Keluarga</option>
                            <option value="maternity" {{ old('category', $package->category) == 'maternity' ? 'selected' : '' }}>Maternity</option>
                            <option value="wedding" {{ old('category', $package->category) == 'wedding' ? 'selected' : '' }}>Wedding</option>
                        </select>
                    </div>

                    <!-- WEDDING SUBCATEGORY -->
                    <div id="wedding_subcategory_field" class="hidden">
                        <label for="subcategory" class="block text-sm font-bold text-gray-700 mb-2">Sub-Kategori Wedding</label>
                        <select name="subcategory" id="subcategory"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">
                            <option value="">Pilih Sub-Kategori</option>
                            <option value="prewedding" {{ old('subcategory', $package->subcategory) == 'prewedding' ? 'selected' : '' }}>Pre-Wedding</option>
                            <option value="akad" {{ old('subcategory', $package->subcategory) == 'akad' ? 'selected' : '' }}>Akad Nikah</option>
                            <option value="resepsi" {{ old('subcategory', $package->subcategory) == 'resepsi' ? 'selected' : '' }}>Resepsi</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <label for="image" class="block text-sm font-bold text-gray-700 mb-2">Foto Paket</label>
                        @if($package->image_path)
                            <div class="mb-4 flex items-center gap-4 rounded-xl border border-gray-200 p-3">
                                <img src="{{ asset('storage/'.$package->image_path) }}" alt="Foto {{ $package->name }}" class="h-24 w-24 rounded-lg object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-gray-700">Foto saat ini</p>
                                    <p class="mt-1 text-xs text-gray-400">Unggah foto baru untuk mengganti foto ini.</p>
                                </div>
                                <button type="button" onclick="document.getElementById('delete-image-form').submit()" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50">Hapus</button>
                            </div>
                        @else
                            <p class="mb-3 rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-3 text-xs text-gray-400">Paket ini belum memiliki foto.</p>
                        @endif
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500 file:mr-4 file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white">
                        <p class="mt-2 text-[10px] font-medium text-gray-400">JPG, JPEG, PNG, atau WEBP · Maksimal 2 MB</p>
                        <img id="package_image_preview" src="" alt="Pratinjau foto paket" class="mt-3 hidden h-48 w-full rounded-xl object-cover">
                    </div>

                    <div class="flex gap-4 pt-4">
                        <a href="{{ route('admin.packages.index') }}"
                           class="flex-1 px-6 py-4 border border-gray-200 text-gray-500 rounded-xl hover:bg-gray-100 transition text-center font-bold">
                            Batal
                        </a>
                        <button type="submit"
                                class="flex-1 px-6 py-4 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition font-bold shadow-lg shadow-indigo-200/50">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                @if($package->image_path)
                <form id="delete-image-form" action="{{ route('admin.packages.image.destroy', $package) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                @endif
            </div>
        </div>
    </div>

<script>
    const priceDisplay = document.getElementById('price_display');
    const priceHidden = document.getElementById('price_hidden');

    function formatRupiah(angka) {
        // 1. Pastikan input adalah string dan ambil hanya angka saja
        let stringAngka = angka.toString().replace(/[^0-9]/g, '');

        // 2. Limit 8 digit
        if (stringAngka.length > 8) {
            stringAngka = stringAngka.substring(0, 8);
        }

        // Jika kosong, kembalikan string kosong
        if (stringAngka === '') return '';

        // 3. Logika pemisah ribuan
        let number_string = stringAngka,
            sisa = number_string.length % 3,
            rupiah = number_string.substr(0, sisa),
            ribuan = number_string.substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return rupiah;
    }

    // Handle pengetikan
    priceDisplay.addEventListener('input', function() {
        // Ambil nilai asli (tanpa titik)
        const rawValue = this.value.replace(/[^0-9]/g, '');

        // Set ke tampilan (dengan titik)
        this.value = formatRupiah(rawValue);

        // Set ke hidden input untuk database (hanya angka)
        priceHidden.value = rawValue.substring(0, 8);
    });

    // Inisialisasi saat load
    window.addEventListener('DOMContentLoaded', () => {
        if (priceHidden.value) {
            // Hilangkan desimal .00 jika ada (dari format database decimal)
            let cleanValue = priceHidden.value.split('.')[0];
            // Bersihkan dari karakter non-angka
            cleanValue = cleanValue.replace(/[^0-9]/g, '');

            priceDisplay.value = formatRupiah(cleanValue);
            priceHidden.value = cleanValue; // Update kembali hidden value agar bersih
        }

        // Subcategory toggle functionality
        const categorySelect = document.getElementById('category');
        const subcategoryField = document.getElementById('wedding_subcategory_field');
        const subcategorySelect = document.getElementById('subcategory');

        function toggleSubcategoryField() {
            if (categorySelect.value === 'wedding') {
                subcategoryField.classList.remove('hidden');
                subcategorySelect.required = true;
            } else {
                subcategoryField.classList.add('hidden');
                subcategorySelect.required = false;
                subcategorySelect.value = '';
            }
        }

        categorySelect.addEventListener('change', toggleSubcategoryField);
        toggleSubcategoryField(); // Check on page load

        // Image preview functionality
        const packageImageInput = document.getElementById('image');
        const packageImagePreview = document.getElementById('package_image_preview');
        packageImageInput?.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) {
                packageImagePreview.classList.add('hidden');
                packageImagePreview.removeAttribute('src');
                return;
            }
            const reader = new FileReader();
            reader.onload = (event) => {
                packageImagePreview.src = event.target.result;
                packageImagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    });

    // Image preview functionality
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('package_image_preview');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.src = '';
            imagePreview.classList.add('hidden');
        }
    });
</script>
        </div>
    </div>
</body>
</html>

@php
    /** @var \App\Models\Car|null $car */
    $car ??= null;
    $photo = config('rental.photo');
@endphp

<div class="max-w-2xl rounded-2xl border border-line bg-white p-5 md:p-6">
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($car)
            @method('PUT')
        @endif

        <div>
            <label for="c-name" class="field-label">Nama mobil</label>
            <input type="text" id="c-name" name="name" required maxlength="255" class="field"
                value="{{ old('name', $car?->name) }}" placeholder="Contoh: Avanza">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="c-year" class="field-label">Tahun</label>
                <input type="number" id="c-year" name="year" required min="1980" max="{{ date('Y') + 1 }}" class="field"
                    value="{{ old('year', $car?->year) }}" inputmode="numeric">
            </div>
            <div>
                <label for="c-transmission" class="field-label">Transmisi</label>
                <select id="c-transmission" name="transmission" required class="field">
                    <option value="">Pilih transmisi</option>
                    @foreach(['Manual', 'Matik'] as $option)
                        <option value="{{ $option }}" @selected(old('transmission', $car?->transmission) === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="c-price" class="field-label">Harga per hari (Rp)</label>
            <input type="number" id="c-price" name="price_per_day" required min="1" step="1" class="field"
                value="{{ old('price_per_day', $car?->price_per_day) }}" inputmode="numeric">
        </div>

        <div>
            <label for="c-image" class="field-label">Foto mobil</label>
            <input type="file" id="c-image" name="image" @required(! $car) accept="image/jpeg,image/png"
                aria-describedby="c-image-help c-image-status"
                data-photo data-photo-status="c-image-status"
                data-min-width="{{ $photo['min_width'] }}" data-min-height="{{ $photo['min_height'] }}"
                class="block w-full text-sm file:mr-3 file:min-h-11 file:cursor-pointer file:rounded-xl file:border-2 file:border-ink file:bg-white file:px-4 file:font-semibold hover:file:bg-brand-50">
            <p id="c-image-help" class="mt-1.5 text-sm text-muted">
                JPG atau PNG, minimal {{ $photo['min_width'] }} x {{ $photo['min_height'] }} px, sebaiknya
                {{ $photo['recommended_width'] }} px atau lebih dengan posisi mendatar. Foto langsung dari kamera HP
                boleh, nanti diperkecil otomatis.
                @if($car) Kosongkan kalau foto tidak diganti. @endif
            </p>
            <p id="c-image-status" class="mt-1 text-sm" role="status" aria-live="polite"></p>

            @if($car?->image_url)
                <div class="mt-3 flex items-start gap-3">
                    <img src="{{ $car->image_url }}" alt="Foto {{ $car->name }} saat ini" width="160" height="120"
                        class="aspect-[4/3] w-40 rounded-xl object-cover">
                    @if($car->hasLowResImage())
                        <p class="rounded-xl bg-accent-50 px-3 py-2 text-sm text-accent-700">
                            Foto sekarang hanya {{ $car->imageWidth() }} px lebarnya dan tampil buram di website.
                            Ganti dengan foto yang lebih besar.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn-brand">{{ $car ? 'Simpan perubahan' : 'Tambah mobil' }}</button>
            <a href="{{ route('admin.cars.index') }}" class="btn-quiet">Batal</a>
        </div>
    </form>
</div>

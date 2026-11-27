@extends('layouts.admin')

@section('title', 'Mobil')
@section('page-title', 'Mobil')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-muted">{{ $cars->total() }} mobil tampil di website.</p>
        <a href="{{ route('admin.cars.create') }}" class="btn-brand">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah mobil
        </a>
    </div>

    @if($cars->isNotEmpty())
        {{-- Ponsel: daftar bertumpuk supaya harga dan aksi tidak tersembunyi di balik scroll samping --}}
        <ul class="divide-y divide-line rounded-2xl border border-line bg-white md:hidden">
            @foreach($cars as $car)
                <li class="flex gap-3 p-3">
                    @if($car->image_url)
                        <img src="{{ $car->image_url }}" alt="" width="80" height="60" loading="lazy"
                            class="aspect-[4/3] w-20 shrink-0 rounded-xl object-cover">
                    @else
                        <span class="flex aspect-[4/3] w-20 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-field">
                            <i class="bi bi-image" aria-hidden="true"></i>
                        </span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold">{{ $car->name }} <span class="font-normal text-muted">{{ $car->year }}</span></p>
                        <p class="text-sm text-muted">{{ $car->transmission }} &middot; Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari</p>
                        @if($car->hasLowResImage())
                            <p class="mt-1 inline-block rounded-full bg-accent-50 px-2.5 py-0.5 text-sm font-semibold text-accent-700">Foto buram, ganti</p>
                        @endif
                        <div class="mt-1 flex gap-1">
                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn-quiet min-h-10 px-2"
                                aria-label="Edit {{ $car->name }} {{ $car->year }}">
                                <i class="bi bi-pencil" aria-hidden="true"></i> Edit
                            </a>
                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST"
                                data-confirm="Hapus {{ $car->name }} ({{ $car->year }})? Ulasannya ikut terhapus.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-quiet min-h-10 px-2"
                                    aria-label="Hapus {{ $car->name }} {{ $car->year }}">
                                    <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="hidden overflow-x-auto rounded-2xl border border-line bg-white md:block">
            <table class="w-full text-left">
                <thead class="border-b border-line text-sm text-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Mobil</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Transmisi</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Harga/hari</th>
                        <th scope="col" class="px-4 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($cars as $car)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($car->image_url)
                                        <img src="{{ $car->image_url }}" alt="" width="64" height="48" loading="lazy"
                                            class="aspect-[4/3] w-16 rounded-xl object-cover">
                                    @else
                                        <span class="flex aspect-[4/3] w-16 items-center justify-center rounded-xl bg-brand-50 text-field">
                                            <i class="bi bi-image" aria-hidden="true"></i>
                                        </span>
                                    @endif
                                    <span>
                                        <span class="block font-semibold">{{ $car->name }}</span>
                                        <span class="text-sm text-muted">{{ $car->year }}</span>
                                        @if($car->hasLowResImage())
                                            <span class="ml-1 rounded-full bg-accent-50 px-2.5 py-0.5 text-sm font-semibold text-accent-700"
                                                title="Lebar foto {{ $car->imageWidth() }} px, minimal {{ config('rental.photo.min_width') }} px">
                                                Foto buram, ganti
                                            </span>
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $car->transmission }}</td>
                            <td class="px-4 py-3 font-semibold">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn-quiet px-3"
                                        aria-label="Edit {{ $car->name }} {{ $car->year }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST"
                                        data-confirm="Hapus {{ $car->name }} ({{ $car->year }})? Ulasannya ikut terhapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-quiet px-3 hover:text-ink"
                                            aria-label="Hapus {{ $car->name }} {{ $car->year }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $cars->links() }}</div>
    @else
        <div class="rounded-2xl border border-line bg-white p-6">
            <p class="font-semibold">Belum ada mobil.</p>
            <p class="mt-1 text-muted">Mobil yang ditambahkan di sini langsung tampil di daftar armada website.</p>
        </div>
    @endif
@endsection

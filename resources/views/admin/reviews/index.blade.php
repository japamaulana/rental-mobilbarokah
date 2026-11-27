@extends('layouts.admin')

@section('title', 'Ulasan')
@section('page-title', 'Ulasan')

@section('content')
    @php
        $tabs = [
            'pending' => "Menunggu ({$pendingCount})",
            'approved' => 'Tampil',
            'all' => 'Semua',
        ];
    @endphp

    <nav aria-label="Saring ulasan" class="mb-4 flex flex-wrap gap-2">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.reviews.index', ['status' => $key]) }}"
                @if($status === $key) aria-current="page" @endif
                @class([
                    'inline-flex min-h-11 items-center rounded-xl px-4 font-semibold transition-colors',
                    'bg-ink text-white' => $status === $key,
                    'border border-line bg-white hover:bg-brand-50' => $status !== $key,
                ])>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if($reviews->isNotEmpty())
        <ul class="divide-y divide-line rounded-2xl border border-line bg-white">
            @foreach($reviews as $review)
                <li class="flex flex-col gap-4 p-4 md:flex-row md:items-start md:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-semibold">{{ $review->name }}</span>
                            <span class="text-brand-700">
                                <span class="sr-only">Rating {{ $review->rating }} dari 5</span>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                @endfor
                            </span>
                            @if($review->approved)
                                <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-sm font-semibold text-brand-700">Tampil</span>
                            @else
                                <span class="rounded-full bg-accent-50 px-2.5 py-0.5 text-sm font-semibold text-accent-700">Menunggu</span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-muted">
                            @if($review->car)
                                <a href="{{ route('car.detail', $review->car_id) }}" class="link font-medium" target="_blank" rel="noopener">
                                    {{ $review->car->name }} ({{ $review->car->year }})
                                </a>
                                &middot;
                            @endif
                            {{ $review->created_at->locale('id')->diffForHumans() }}
                        </p>
                        <p class="mt-3 whitespace-pre-line break-words">{{ $review->comment }}</p>
                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2">
                        @if($review->approved)
                            <form action="{{ route('admin.reviews.unapprove', $review->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-outline min-h-10 px-3 text-sm">
                                    <i class="bi bi-eye-slash" aria-hidden="true"></i> Sembunyikan
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-brand min-h-10 px-3 text-sm">
                                    <i class="bi bi-check-lg" aria-hidden="true"></i> Setujui
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                            data-confirm="Hapus ulasan dari {{ $review->name }} secara permanen?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-quiet min-h-10 px-3 text-sm">
                                <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">{{ $reviews->links() }}</div>
    @else
        <div class="rounded-2xl border border-line bg-white p-6">
            @if($status === 'pending')
                <p class="font-semibold">Tidak ada ulasan yang menunggu dicek.</p>
                <p class="mt-1 text-muted">Ulasan baru dari halaman detail mobil akan muncul di sini.</p>
            @else
                <p class="font-semibold">Belum ada ulasan di kategori ini.</p>
            @endif
        </div>
    @endif
@endsection

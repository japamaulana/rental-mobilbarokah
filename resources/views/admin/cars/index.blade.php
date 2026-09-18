@extends('layouts.admin')

@section('title', 'Kelola Mobil')

@section('page-title', 'Kelola Mobil')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Mobil</h3>
            <a href="{{ route('admin.cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="bi bi-plus-lg mr-1"></i> Tambah Mobil
            </a>
        </div>
        <div class="p-6">
            @if($cars->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-sm">
                                <th class="pb-3">Gambar</th>
                                <th class="pb-3">Nama Mobil</th>
                                <th class="pb-3">Tahun</th>
                                <th class="pb-3">Transmisi</th>
                                <th class="pb-3">Harga/Hari</th>
                                <th class="pb-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cars as $car)
                                <tr class="border-t border-gray-100">
                                    <td class="py-3">
                                        @if($car->image_url)
                                            <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-16 h-12 object-cover rounded">
                                        @else
                                            <div class="w-16 h-12 bg-gray-200 rounded flex items-center justify-center">
                                                <i class="bi bi-image text-gray-400"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3">{{ $car->name }}</td>
                                    <td class="py-3">{{ $car->year }}</td>
                                    <td class="py-3">{{ $car->transmission }}</td>
                                    <td class="py-3">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</td>
                                    <td class="py-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada mobil.</p>
            @endif
        </div>
    </div>
@endsection
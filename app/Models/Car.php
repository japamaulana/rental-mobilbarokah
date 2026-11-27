<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'year', 'transmission', 'price_per_day', 'image'];

    protected $casts = [
        'year' => 'integer',
        'price_per_day' => 'integer',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('approved', true);
    }

    /**
     * Filter katalog dari query string: search, transmission, min/max_price, min/max_year.
     * Nilai yang tidak valid diabaikan, bukan ditolak, supaya URL lama tidak error.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim(strip_tags((string) ($filters['search'] ?? '')));
        if ($search !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $escaped = addcslashes($search, '%_\\');
            $query->where('name', $operator, "%{$escaped}%");
        }

        $transmission = $filters['transmission'] ?? null;
        if (in_array($transmission, config('security.input_validation.allowed_transmissions'), true)) {
            $query->where('transmission', $transmission);
        }

        $int = fn (string $key, int $min, int $max) => filter_var(
            $filters[$key] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => $min, 'max_range' => $max]]
        );

        $maxYear = (int) date('Y') + 1;

        if (($v = $int('min_price', 0, PHP_INT_MAX)) !== false) {
            $query->where('price_per_day', '>=', $v);
        }
        if (($v = $int('max_price', 0, PHP_INT_MAX)) !== false) {
            $query->where('price_per_day', '<=', $v);
        }
        if (($v = $int('min_year', 1900, $maxYear)) !== false) {
            $query->where('year', '>=', $v);
        }
        if (($v = $int('max_year', 1900, $maxYear)) !== false) {
            $query->where('year', '<=', $v);
        }

        return $query;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        // Upload dari admin ada di storage publik; gambar bawaan seeder ada di public/images/cars.
        if (Storage::disk('public')->exists('cars/'.$this->image)) {
            return asset('storage/cars/'.$this->image);
        }

        return asset('images/cars/'.$this->image);
    }

    /**
     * Lebar foto dalam piksel, atau null kalau foto tidak ada / tidak terbaca.
     * Dipakai admin untuk menandai foto yang terlalu kecil dan tampil buram di kartu.
     */
    public function imageWidth(): ?int
    {
        if (! $this->image) {
            return null;
        }

        $disk = Storage::disk('public');
        $path = $disk->exists('cars/'.$this->image)
            ? $disk->path('cars/'.$this->image)
            : public_path('images/cars/'.$this->image);

        $size = is_file($path) ? @getimagesize($path) : false;

        return $size ? (int) $size[0] : null;
    }

    public function hasLowResImage(): bool
    {
        $width = $this->imageWidth();

        return $width !== null && $width < config('rental.photo.min_width');
    }

    public function deleteStoredImage(): void
    {
        if ($this->image) {
            Storage::disk('public')->delete('cars/'.$this->image);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_cars(): void
    {
        Car::factory()->create(['name' => 'Avanza Veloz']);

        $this->get('/')->assertOk()->assertSee('Avanza Veloz');
    }

    public function test_home_page_is_paginated(): void
    {
        Car::factory()->count(config('rental.cars_per_page') + 3)->create();

        $response = $this->get('/');

        $response->assertOk();
        $this->assertCount(config('rental.cars_per_page'), $response->viewData('cars'));
        $this->assertSame(2, $response->viewData('cars')->lastPage());
    }

    public function test_search_filters_by_name_transmission_price_and_year(): void
    {
        Car::factory()->create(['name' => 'Innova Reborn', 'transmission' => 'Matik', 'price_per_day' => 500000, 'year' => 2020]);
        Car::factory()->create(['name' => 'Innova Lama', 'transmission' => 'Manual', 'price_per_day' => 300000, 'year' => 2012]);
        Car::factory()->create(['name' => 'Xenia', 'transmission' => 'Matik', 'price_per_day' => 350000, 'year' => 2021]);

        $this->getJson('/search?search=innova')->assertOk()->assertJsonPath('count', 2);
        $this->getJson('/search?transmission=Matik')->assertJsonPath('count', 2);
        $this->getJson('/search?min_price=400000')->assertJsonPath('cars.0.name', 'Innova Reborn');
        $this->getJson('/search?max_year=2015')->assertJsonPath('cars.0.name', 'Innova Lama');
    }

    public function test_search_ignores_invalid_filters(): void
    {
        Car::factory()->count(2)->create();

        $this->getJson('/search?transmission=Hybrid&min_price=abc&min_year=-5')
            ->assertOk()
            ->assertJsonPath('count', 2);
    }

    public function test_search_treats_like_wildcards_literally(): void
    {
        Car::factory()->create(['name' => 'Avanza']);

        $this->getJson('/search?search=%25')->assertJsonPath('count', 0);
    }

    public function test_detail_page_shows_only_approved_reviews(): void
    {
        $car = Car::factory()->create();
        Review::factory()->for($car)->create(['comment' => 'Mobil bersih sekali', 'rating' => 4]);
        Review::factory()->for($car)->pending()->create(['comment' => 'Spam link promo']);

        $this->get(route('car.detail', $car))
            ->assertOk()
            ->assertSee('Mobil bersih sekali')
            ->assertDontSee('Spam link promo')
            ->assertSee('4,0 dari 5');
    }

    public function test_home_hero_uses_real_fleet_numbers(): void
    {
        Car::factory()->create(['price_per_day' => 450000]);
        Car::factory()->create(['price_per_day' => 325000]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sewa mobil di Karawang mulai Rp 325.000 per hari')
            ->assertSee('2 mobil siap disewa');
    }

    public function test_terms_and_contact_follow_official_brochure(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeInOrder([
                'KTP suami dan istri, atau orang tua',
                'SIM (Surat Izin Mengemudi)',
                'KK (Kartu Keluarga)',
                'Surat nikah',
                'Kartu identitas karyawan (ID card)',
                'Tagihan telepon dan listrik',
                'Bersedia difoto',
                'Bersedia menaruh motor',
                'Bersedia disurvei tempat tinggalnya',
            ])
            ->assertSee('Semua persyaratan wajib asli.')
            ->assertSee('Jalan Ciherang No. 189, RT 001/RW 006, Desa Wadas')
            ->assertSee('href="tel:+622678457550"', false)
            ->assertSee('href="mailto:barokah.warnawarni@gmail.com"', false);
    }

    public function test_availability_form_lists_fleet_and_targets_whatsapp(): void
    {
        Car::factory()->create(['name' => 'Innova', 'year' => 2015, 'transmission' => 'Matik', 'price_per_day' => 500000]);

        $response = $this->get('/');

        $response->assertSee('action="https://wa.me/'.config('rental.whatsapp_number').'"', false)
            ->assertSee('Innova 2015, Matik, Rp 500.000/hari');

        $this->assertStringContainsString("form-action 'self' https://wa.me", $response->headers->get('Content-Security-Policy'));
    }

    public function test_pages_have_unique_titles(): void
    {
        $car = Car::factory()->create(['name' => 'Xpander', 'year' => 2018]);

        $this->get('/')->assertSee('<title>Barokah Warna-Warni: Sewa Mobil Harian di Karawang</title>', false);
        $this->get(route('car.detail', $car))->assertSee('<title>Sewa Xpander 2018: Barokah Warna-Warni</title>', false);
    }

    public function test_unknown_car_returns_404(): void
    {
        $this->get('/car/999')->assertNotFound();
    }

    public function test_review_is_stored_as_pending(): void
    {
        $car = Car::factory()->create();

        $this->post(route('car.review', $car), [
            'name' => 'M. Rizki Ñandar',
            'rating' => 5,
            'comment' => 'Pelayanan <b>ramah</b>',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'car_id' => $car->id,
            'name' => 'M. Rizki Ñandar',
            'comment' => 'Pelayanan ramah',
            'approved' => false,
        ]);
    }

    public function test_review_validation_rejects_bad_input(): void
    {
        $car = Car::factory()->create();

        $this->post(route('car.review', $car), [
            'name' => '<script>alert(1)</script>',
            'rating' => 9,
            'comment' => str_repeat('a', 1001),
        ])->assertSessionHasErrors(['name', 'rating', 'comment']);

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_review_submissions_are_rate_limited(): void
    {
        $car = Car::factory()->create();
        $payload = ['name' => 'Budi', 'rating' => 5, 'comment' => 'Mantap'];

        for ($i = 0; $i < config('security.rate_limiting.review'); $i++) {
            $this->post(route('car.review', $car), $payload)->assertRedirect();
        }

        $this->post(route('car.review', $car), $payload)->assertTooManyRequests();
    }

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringNotContainsString('unsafe-eval', $csp);
    }
}

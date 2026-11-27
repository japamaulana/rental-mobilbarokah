<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Car;
use App\Models\Review;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::factory()->create();
    }

    private function carPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Brio Satya',
            'year' => 2022,
            'transmission' => 'Matik',
            'price_per_day' => 350000,
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/reviews')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_with_password_containing_angle_brackets(): void
    {
        Admin::factory()->create(['username' => 'boss', 'password' => 'p<a>ss-word-123']);

        $this->post(route('admin.login.submit'), ['username' => 'boss', 'password' => 'p<a>ss-word-123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated('admin');
    }

    public function test_wrong_password_is_rejected(): void
    {
        Admin::factory()->create(['username' => 'boss']);

        $this->post(route('admin.login.submit'), ['username' => 'boss', 'password' => 'salah'])
            ->assertSessionHasErrors('username');

        $this->assertGuest('admin');
    }

    public function test_login_page_views_do_not_consume_login_attempts(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->get(route('admin.login'))->assertOk();
        }
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        Admin::factory()->create(['username' => 'boss']);

        for ($i = 0; $i < config('security.rate_limiting.login'); $i++) {
            $this->post(route('admin.login.submit'), ['username' => 'boss', 'password' => 'salah']);
        }

        $this->post(route('admin.login.submit'), ['username' => 'boss', 'password' => 'salah'])
            ->assertTooManyRequests();
    }

    public function test_admin_seeder_requires_strong_password(): void
    {
        // Laravel membaca $_SERVER dan $_ENV sebelum getenv(), jadi ketiganya diganti.
        $original = [$_SERVER['ADMIN_PASSWORD'] ?? null, $_ENV['ADMIN_PASSWORD'] ?? null, getenv('ADMIN_PASSWORD')];
        $_SERVER['ADMIN_PASSWORD'] = $_ENV['ADMIN_PASSWORD'] = 'pendek';
        putenv('ADMIN_PASSWORD=pendek');
        $this->expectException(RuntimeException::class);

        try {
            $this->seed(AdminSeeder::class);
        } finally {
            [$server, $env, $getenv] = $original;
            if ($server === null) {
                unset($_SERVER['ADMIN_PASSWORD']);
            } else {
                $_SERVER['ADMIN_PASSWORD'] = $server;
            }
            if ($env === null) {
                unset($_ENV['ADMIN_PASSWORD']);
            } else {
                $_ENV['ADMIN_PASSWORD'] = $env;
            }
            putenv($getenv === false ? 'ADMIN_PASSWORD' : "ADMIN_PASSWORD={$getenv}");
        }
    }

    public function test_admin_can_create_car_with_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.cars.store'), $this->carPayload([
                'image' => UploadedFile::fake()->image('brio.jpg', 1200, 900),
            ]))
            ->assertRedirect(route('admin.cars.index'));

        $car = Car::firstOrFail();
        $this->assertSame('Brio Satya', $car->name);
        Storage::disk('public')->assertExists('cars/'.$car->image);
    }

    public function test_photo_smaller_than_minimum_is_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.cars.store'), $this->carPayload([
                'image' => UploadedFile::fake()->image('kecil.jpg', 360, 270),
            ]))
            ->assertSessionHasErrors(['image' => 'Foto terlalu kecil. Minimal 800 x 600 piksel supaya tidak buram di website.']);

        $this->assertDatabaseCount('cars', 0);
    }

    public function test_dashboard_and_car_list_flag_low_resolution_photos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cars/kecil.jpg', UploadedFile::fake()->image('kecil.jpg', 259, 194)->getContent());
        Storage::disk('public')->put('cars/besar.jpg', UploadedFile::fake()->image('besar.jpg', 1600, 900)->getContent());
        Car::factory()->create(['name' => 'Confero', 'year' => 2019, 'image' => 'kecil.jpg']);
        Car::factory()->create(['name' => 'Xpander', 'year' => 2018, 'image' => 'besar.jpg']);

        $this->actingAs($this->admin(), 'admin');

        $this->get(route('admin.dashboard'))
            ->assertSee('1 foto mobil tampil buram')
            ->assertSee('Ganti foto Confero (2019)')
            ->assertDontSee('Ganti foto Xpander');

        $this->get(route('admin.cars.index'))->assertSee('Foto buram, ganti');
    }

    public function test_car_validation_rejects_out_of_range_values(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.cars.store'), $this->carPayload([
                'year' => 99999,
                'price_per_day' => -1,
                'transmission' => 'CVT',
            ]))
            ->assertSessionHasErrors(['year', 'price_per_day', 'transmission', 'image']);
    }

    public function test_updating_image_deletes_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cars/old.jpg', 'x');
        $car = Car::factory()->create(['image' => 'old.jpg']);

        $this->actingAs($this->admin(), 'admin')
            ->put(route('admin.cars.update', $car), $this->carPayload([
                'image' => UploadedFile::fake()->image('new.jpg', 1200, 900),
            ]))
            ->assertRedirect(route('admin.cars.index'));

        $car->refresh();
        Storage::disk('public')->assertMissing('cars/old.jpg');
        Storage::disk('public')->assertExists('cars/'.$car->image);
        $this->assertSame('Brio Satya', $car->name);
    }

    public function test_updating_without_image_keeps_existing_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cars/keep.jpg', 'x');
        $car = Car::factory()->create(['image' => 'keep.jpg']);

        $this->actingAs($this->admin(), 'admin')
            ->put(route('admin.cars.update', $car), $this->carPayload());

        $this->assertSame('keep.jpg', $car->fresh()->image);
        Storage::disk('public')->assertExists('cars/keep.jpg');
    }

    public function test_deleting_car_deletes_image_and_reviews(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cars/gone.jpg', 'x');
        $car = Car::factory()->create(['image' => 'gone.jpg']);
        Review::factory()->for($car)->create();

        $this->actingAs($this->admin(), 'admin')
            ->delete(route('admin.cars.destroy', $car))
            ->assertRedirect(route('admin.cars.index'));

        $this->assertModelMissing($car);
        $this->assertDatabaseCount('reviews', 0);
        Storage::disk('public')->assertMissing('cars/gone.jpg');
    }

    public function test_admin_pages_render(): void
    {
        $car = Car::factory()->create();
        Review::factory()->for($car)->pending()->create(['comment' => 'Perlu dicek']);

        $admin = $this->admin();
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('1 ulasan menunggu dicek');
        $this->get(route('admin.cars.index'))->assertOk()->assertSee($car->name);
        $this->get(route('admin.cars.create'))->assertOk();
        $this->get(route('admin.cars.edit', $car))->assertOk();
        $this->get(route('admin.reviews.index'))->assertOk()->assertSee('Perlu dicek');
    }

    public function test_admin_can_moderate_reviews(): void
    {
        $review = Review::factory()->pending()->create();
        $this->actingAs($this->admin(), 'admin');

        $this->patch(route('admin.reviews.approve', $review))->assertRedirect();
        $this->assertTrue($review->fresh()->approved);

        $this->patch(route('admin.reviews.unapprove', $review))->assertRedirect();
        $this->assertFalse($review->fresh()->approved);

        $this->delete(route('admin.reviews.destroy', $review))->assertRedirect();
        $this->assertModelMissing($review);
    }

    public function test_admin_can_log_out(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }
}

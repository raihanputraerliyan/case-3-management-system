<?php

namespace Tests\Feature;

use App\Jobs\ProcessCacheCleanup;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Products\Index;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class Case3RequirementTest extends TestCase
{
    use RefreshDatabase;

    /** 1. Test Custom Register & Login (Mandiri dengan Hash & Auth) */
    public function test_custom_registration_creates_hashed_user_and_authenticates(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Budi Santoso')
            ->set('email', 'budi@example.com')
            ->set('password', 'secret12345')
            ->set('password_confirmation', 'secret12345')
            ->call('register')
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'name' => 'Budi Santoso',
        ]);

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertTrue(Hash::check('secret12345', $user->password), 'Password harus dienkripsi dengan Hash::make');
        $this->assertAuthenticatedAs($user);
    }

    public function test_registered_user_can_log_in_after_registration_request_finishes(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Budi Santoso')
            ->set('email', 'login-later@example.com')
            ->set('password', 'secret12345')
            ->set('password_confirmation', 'secret12345')
            ->call('register')
            ->assertRedirect(route('products.index'));

        Auth::logout();

        Livewire::test(Login::class)
            ->set('email', 'login-later@example.com')
            ->set('password', 'secret12345')
            ->call('login')
            ->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs(User::where('email', 'login-later@example.com')->firstOrFail());
    }

    public function test_seeded_demo_account_can_log_in_after_reseeding(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertDatabaseCount('users', 2);
        $this->assertTrue(Hash::check('password123', $user->password));

        Livewire::test(Login::class)
            ->set('email', 'admin@example.com')
            ->set('password', 'password123')
            ->call('login')
            ->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_demo_credentials_are_not_shown_on_login_page(): void
    {
        config(['app.env' => 'local']);

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('admin@example.com')
            ->assertDontSee('password123');
    }

    public function test_active_and_trashed_products_have_independent_sequential_numbers(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Product::create([
            'name' => 'Deleted first product',
            'price' => 100,
            'stock' => 1,
        ])->delete();

        Product::create([
            'name' => 'Active sequential product',
            'price' => 200,
            'stock' => 2,
        ]);

        Livewire::test(Index::class)
            ->set('search', 'Active sequential product')
            ->assertSee('Active sequential product')
            ->assertSee('#1')
            ->assertDontSee('#2')
            ->call('toggleTrashView', true)
            ->set('search', 'Deleted first product')
            ->assertSee('Deleted first product')
            ->assertSee('#1')
            ->assertDontSee('#2');
    }

    public function test_product_search_matches_prices_with_or_without_rupiah_spacing_and_separators(): void
    {
        $this->actingAs(User::factory()->create());

        Product::create([
            'name' => 'Price search product',
            'price' => 1200000,
            'stock' => 1,
        ]);

        foreach (['1200000', '1.200.000', 'Rp1.200.000', 'Rp 1.200.000'] as $search) {
            Livewire::test(Index::class)
                ->set('search', $search)
                ->assertSee('Price search product');
        }
    }

    public function test_product_navigation_link_is_hidden_from_dashboard_layout(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('Kelola Produk (CRUD)');
    }

    public function test_custom_login_authenticates_user_with_hash(): void
    {
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => Hash::make('password_aman_123'),
        ]);

        Livewire::test(Login::class)
            ->set('email', 'siti@example.com')
            ->set('password', 'password_aman_123')
            ->call('login')
            ->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_custom_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'wrong@example.com',
            'password' => Hash::make('password123'),
        ]);

        Livewire::test(Login::class)
            ->set('email', 'wrong@example.com')
            ->set('password', 'salah_password')
            ->call('login')
            ->assertHasErrors(['email']);

        $this->assertGuest();
    }

    /** 2. Test CRUD & Soft Deletes */
    public function test_product_crud_and_soft_delete_lifecycle(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // CREATE
        $product = Product::create([
            'name' => 'Mouse Gaming Wireless',
            'price' => 500000,
            'stock' => 20,
            'description' => 'Sensor optik responsif',
        ]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'deleted_at' => null]);

        // UPDATE
        $product->update(['price' => 450000]);
        $this->assertEquals(450000, $product->fresh()->price);

        // SOFT DELETE
        $product->delete();
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        // RESTORE
        $product->restore();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'deleted_at' => null]);

        // FORCE DELETE
        $product->forceDelete();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_dashboard_shows_user_presence_and_product_metrics(): void
    {
        config(['session.driver' => 'database']);

        $users = User::factory()->count(3)->create();
        $activeTimestamp = now()->timestamp;

        DB::table('sessions')->insert([
            [
                'id' => 'active-session-one',
                'user_id' => $users[0]->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Browser',
                'payload' => 'payload',
                'last_activity' => $activeTimestamp,
            ],
            [
                'id' => 'active-session-two',
                'user_id' => $users[0]->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Browser',
                'payload' => 'payload',
                'last_activity' => $activeTimestamp,
            ],
            [
                'id' => 'inactive-session',
                'user_id' => $users[1]->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Browser',
                'payload' => 'payload',
                'last_activity' => now()->subMinutes(6)->timestamp,
            ],
        ]);

        $activeProduct = Product::create([
            'name' => 'Produk Dashboard Aktif',
            'price' => 100,
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Produk Dashboard Terhapus',
            'price' => 200,
            'stock' => 5,
        ])->delete();

        $this->actingAs($users[0]);

        Livewire::test(Index::class)
            ->assertSee('Total Pengguna')
            ->assertSee('Sedang Online')
            ->assertSee('Sedang Offline')
            ->assertSee('Produk Aktif')
            ->assertSee('Produk di Sampah')
            ->assertDontSee('Navigasi Cepat')
            ->assertSee('3')
            ->assertSee('1')
            ->assertSee('2')
            ->assertSee((string) $activeProduct->name);
    }

    /** 3. Test Cache Implementation */
    public function test_cache_stores_and_flushes_product_data(): void
    {
        $cacheKey = 'test_cache_key';
        Cache::put($cacheKey, 'nilai_cache', 60);

        $this->assertTrue(Cache::has($cacheKey));
        $this->assertEquals('nilai_cache', Cache::get($cacheKey));

        Cache::forget($cacheKey);
        $this->assertFalse(Cache::has($cacheKey));
    }

    /** 4. Test Job & Queue */
    public function test_queue_job_can_be_dispatched(): void
    {
        Queue::fake();

        ProcessCacheCleanup::dispatch();

        Queue::assertPushed(ProcessCacheCleanup::class);
    }

    /** 5. Test REST API Endpoints */
    public function test_api_product_crud_endpoints(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Test GET Products (Public / Protected)
        $response = $this->getJson('/api/products');
        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data']);

        // Test POST Product (Protected Sanctum)
        $createResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/products', [
                'name' => 'Webcam 4K Ultra HD',
                'price' => 1200000,
                'stock' => 15,
                'description' => 'Autofocus dengan mikrofon stereo ganda',
            ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('success', true);

        $productId = $createResponse->json('data.id');

        // Test DELETE Product (Soft Delete via API)
        $deleteResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson("/api/products/{$productId}");

        $deleteResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('products', ['id' => $productId]);

        // Test RESTORE Product via API
        $restoreResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson("/api/products/{$productId}/restore");

        $restoreResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('products', ['id' => $productId, 'deleted_at' => null]);
    }

    /** 6. Test API Authentication (Register, Login, Profile, Logout) */
    public function test_api_auth_lifecycle(): void
    {
        // 1. API Register
        $regResponse = $this->postJson('/api/register', [
            'name' => 'Rina Melati',
            'email' => 'rina@example.com',
            'password' => 'securepass123',
            'password_confirmation' => 'securepass123',
        ]);

        $regResponse->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['user', 'token']]);

        // 2. API Login
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'rina@example.com',
            'password' => 'securepass123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $apiToken = $loginResponse->json('data.token');

        // 3. API Profile (Protected)
        $profileResponse = $this->withHeader('Authorization', 'Bearer '.$apiToken)
            ->getJson('/api/user');

        $profileResponse->assertStatus(200)
            ->assertJsonPath('data.email', 'rina@example.com');

        // 4. API Logout
        $logoutResponse = $this->withHeader('Authorization', 'Bearer '.$apiToken)
            ->postJson('/api/logout');

        $logoutResponse->assertStatus(200)
            ->assertJsonPath('success', true);
    }
}

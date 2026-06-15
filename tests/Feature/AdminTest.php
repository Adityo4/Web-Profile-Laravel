<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Gallery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed the database for each test
        $this->seed();
    }

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_correct_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@rusorasamakmur.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_admin_cannot_login_with_incorrect_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@rusorasamakmur.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_admin_can_access_dashboard()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_admin_can_create_category()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Dimsum Premium',
            'description' => 'Dimsum dengan ayam premium',
            'image_url' => '🥟',
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', [
            'name' => 'Dimsum Premium',
            'slug' => 'dimsum-premium',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'CREATE_CATEGORY',
        ]);
    }

    public function test_admin_can_create_product()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();
        $category = Category::first();

        $response = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Sosis Jumbo Bakar',
            'category_id' => $category->id,
            'price' => 60000,
            'size_unit' => '500g',
            'description' => 'Sosis sapi jumbo bakar lezat',
            'is_active' => 1,
            'image_url' => 'https://example.com/sosis.jpg',
        ]);

        $response->assertRedirect('/admin?tab=products');
        $this->assertDatabaseHas('products', [
            'name' => 'Sosis Jumbo Bakar',
            'slug' => 'sosis-jumbo-bakar',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'CREATE_PRODUCT',
        ]);
    }

    public function test_admin_can_update_settings()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();

        $response = $this->actingAs($admin)->post('/admin/settings', [
            'whatsapp_number' => '085111222333',
            'phone' => '(021) 9999-8888',
            'email' => 'new-info@rusorasamakmur.com',
            'address' => 'Jl. Baru No. 12',
            'ops_days' => 'Senin - Minggu',
            'ops_hours' => '07.00 - 18.00 WIB',
        ]);

        $response->assertRedirect('/admin?tab=settings');
        $this->assertEquals('085111222333', Setting::get('whatsapp_number'));
        $this->assertEquals('new-info@rusorasamakmur.com', Setting::get('email'));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'UPDATE_SETTINGS',
        ]);
    }

    public function test_admin_can_create_testimonial()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();

        $response = $this->actingAs($admin)->post('/admin/testimonials', [
            'partner_name' => 'Resto Indo',
            'role' => 'Manager',
            'rating' => 5,
            'content' => 'Layanan yang luar biasa dan produk berkualitas tinggi.',
            'is_visible' => 1,
        ]);

        $response->assertRedirect('/admin?tab=testimonials');
        $this->assertDatabaseHas('testimonials', [
            'partner_name' => 'Resto Indo',
            'role' => 'Manager',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'CREATE_TESTIMONIAL',
        ]);
    }

    public function test_admin_can_toggle_testimonial()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();
        $testimonial = Testimonial::first();
        $originalVisibility = $testimonial->is_visible;

        $response = $this->actingAs($admin)->post("/admin/testimonials/{$testimonial->id}/toggle");

        $response->assertRedirect('/admin?tab=testimonials');
        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'is_visible' => !$originalVisibility,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'TOGGLE_TESTIMONIAL',
        ]);
    }

    public function test_admin_can_create_gallery_item()
    {
        $admin = User::where('email', 'admin@rusorasamakmur.com')->first();

        $response = $this->actingAs($admin)->post('/admin/gallery', [
            'image_url' => 'https://example.com/gallery1.jpg',
            'title' => 'Foto Dokumentasi Baru',
            'description' => 'Keterangan dokumentasi foto baru',
        ]);

        $response->assertRedirect('/admin?tab=gallery');
        $this->assertDatabaseHas('galleries', [
            'title' => 'Foto Dokumentasi Baru',
            'image_url' => 'https://example.com/gallery1.jpg',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'CREATE_GALLERY_ITEM',
        ]);
    }
}

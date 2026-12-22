<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([AdminUserSeeder::class, CategorySeeder::class, ProductSeeder::class]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_manage_categories_products_and_orders(): void
    {
        $admin = User::where('email', 'admin@noves-engineering.com')->first();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'Noves2026!',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('لوحة القيادة');

        // Create Category
        $this->actingAs($admin)->post('/admin/categories', [
            'name_ar' => 'فئة اختبار',
            'slug' => 'test-cat',
            'sort_order' => 9,
        ])->assertRedirect('/admin/categories');

        $cat = Category::where('slug', 'test-cat')->first();
        $this->assertNotNull($cat);

        // Create Product
        $this->actingAs($admin)->post('/admin/products', [
            'name_ar' => 'منتج اختبار شمسي',
            'sku' => 'NV-TEST-01',
            'category_id' => $cat->id,
            'price' => 550,
            'unit_ar' => 'للوحدة',
            'stock' => 10,
            'short_desc_ar' => 'وصف تجريبي',
            'description_ar' => '<h3>مميزات المنتج</h3><p>أداء عالٍ <strong>مضمون</strong>.</p><script>alert(1)</script>',
            'specs_text' => '550 واط, ضمان 10 سنوات',
            'details_text' => "القدرة: 550 واط\nالضمان: 10 سنوات",
            'is_featured' => '1',
        ])->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', ['sku' => 'NV-TEST-01']);
        $created = Product::where('sku', 'NV-TEST-01')->first();
        $this->assertStringContainsString('<h3>مميزات المنتج</h3>', $created->description_ar);
        $this->assertStringNotContainsString('<script>', $created->description_ar);

        // Update Order Status
        $order = Order::create([
            'ref_number' => 'NV-2026-9999',
            'customer_name' => 'خالد',
            'customer_phone' => '22113344',
            'city' => 'تونس',
            'address' => 'العنوان',
            'delivery_method' => 'delivery',
            'payment_method' => 'cod',
            'subtotal' => 550,
            'shipping' => 15,
            'total' => 565,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->ref_number}/status", ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'confirmed']);
    }
}

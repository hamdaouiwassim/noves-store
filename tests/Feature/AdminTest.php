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
use Illuminate\Http\UploadedFile;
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

    public function test_admin_can_update_store_settings(): void
    {
        $admin = User::where('email', 'admin@noves-engineering.com')->first();

        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);

        $this->actingAs($admin)->put('/admin/settings', [
            'store_name' => 'نوفيس ستور تونس',
            'announcement_text' => 'شحن سريع لجميع الولايات',
            'email' => 'sales@noves.tn',
            'phone' => '+216 71 999 888',
            'whatsapp' => '+216 20 999 888',
            'address' => 'المركز العمراني الشمالي، تونس',
            'working_hours' => '08:30–17:30',
            'website_url' => 'noves.tn',
            'free_shipping_threshold' => 3000,
            'shipping_fee' => 20,
        ])->assertRedirect('/admin/settings');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('sales@noves.tn')
            ->assertSee('+216 71 999 888')
            ->assertSee('المركز العمراني الشمالي، تونس');
    }

    public function test_admin_can_upload_optional_pdf_and_customer_can_download_it(): void
    {
        $admin = User::where('email', 'admin@noves-engineering.com')->first();
        $category = Category::where('slug', 'photovoltaique')->first();
        $pdf = UploadedFile::fake()->create('solar-datasheet.pdf', 120, 'application/pdf');

        $this->actingAs($admin)->post('/admin/products', [
            'name_ar' => 'منتج ببطاقة تقنية PDF',
            'sku' => 'NV-PDF-01',
            'category_id' => $category->id,
            'price' => 750,
            'unit_ar' => 'للوحدة',
            'stock' => 5,
            'short_desc_ar' => 'وصف مع وثيقة PDF',
            'document_file' => $pdf,
        ])->assertRedirect('/admin/products');

        $product = Product::where('sku', 'NV-PDF-01')->first();
        $this->assertNotNull($product->document_path);
        $this->assertFileExists(public_path($product->document_path));

        $this->get(route('store.product', $product))
            ->assertStatus(200)
            ->assertSee('تحميل البطاقة التقنية للمنتج (PDF)');

        $this->get(route('store.product.document', $product))
            ->assertStatus(200)
            ->assertDownload('nv-pdf-01-datasheet.pdf');

        @unlink(public_path($product->document_path));
    }
}

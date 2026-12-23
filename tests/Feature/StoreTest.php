<?php

namespace Tests\Feature;

use App\Models\Order;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CategorySeeder::class, ProductSeeder::class]);
    }

    public function test_home_page_displays_arabic_catalog_and_categories(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('الطاقة الشمسية');
        $response->assertSee('الشبكات');
        $response->assertSee('Noves HelioMax');
    }

    public function test_category_and_subcategory_filtering_works(): void
    {
        $response = $this->get('/?category=photovoltaique&sub=onduleur');

        $response->assertStatus(200);
        $response->assertSee('Noves CoreGrid');
    }

    public function test_product_detail_page_renders(): void
    {
        $response = $this->get('/product/nv-pv-580');

        $response->assertStatus(200);
        $response->assertSee('وصف المنتج المفصل');
        $response->assertSee('المواصفات التقنية الكاملة');
        $response->assertSee('NV-PV580-BF');
    }

    public function test_cart_and_checkout_creates_order(): void
    {
        $this->post('/cart/add', ['product_id' => 1, 'quantity' => 2])->assertRedirect();

        $this->get('/cart')->assertStatus(200)->assertSee('Noves HelioMax');

        $response = $this->post('/checkout', [
            'customer_name' => 'أحمد بن علي',
            'customer_phone' => '20123456',
            'customer_email' => 'ahmed@example.com',
            'city' => 'تونس',
            'address' => 'شارع الحبيب بورقيبة',
            'delivery_method' => 'delivery',
            'payment_method' => 'cod',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('order.confirmation', $order));
        $this->get(route('order.confirmation', $order))
            ->assertStatus(200)
            ->assertSee($order->ref_number);
    }

    public function test_www_redirects_to_non_www(): void
    {
        $response = $this->get('http://www.noves-engineering.com/cart?step=1');

        $response->assertStatus(301);
        $response->assertRedirect('http://noves-engineering.com/cart?step=1');
    }

    public function test_language_defaults_to_arabic_and_can_switch_to_french(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('dir="rtl"', false)
            ->assertSee('الطاقة الشمسية');

        $this->post('/locale', ['locale' => 'fr'])->assertRedirect();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('dir="ltr"', false)
            ->assertSee('Photovoltaïque')
            ->assertSee('Ajouter au panier');
    }

    public function test_promotions_display_discount_and_apply_to_cart(): void
    {
        $this->get('/?promo=1')
            ->assertStatus(200)
            ->assertSee('-12%')
            ->assertSee('369');

        $this->post('/cart/add', ['product_id' => 1, 'quantity' => 1])->assertRedirect();
        $this->get('/cart')->assertStatus(200)->assertSee('369');
    }
}

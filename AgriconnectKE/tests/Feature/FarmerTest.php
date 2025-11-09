<?php
// tests/Feature/FarmerTest.php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FarmerTest extends TestCase
{
    use RefreshDatabase;

    protected $farmer;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a farmer user directly
        $this->farmer = User::create([
            'name' => 'Test Farmer',
            'email' => 'farmer@example.com',
            'password' => bcrypt('password'),
            'role' => 'farmer',
            'phone' => '+254711223344',
            'address' => 'Farm Address'
        ]);
        
        $this->actingAs($this->farmer);
    }

    public function test_farmer_can_access_dashboard()
    {
        $response = $this->get(route('farmer.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Farmer Dashboard');
    }

    public function test_farmer_can_create_product()
    {
        Storage::fake('public');

        $response = $this->post(route('farmer.products.store'), [
            'name' => 'Test Product',
            'description' => 'Test product description',
            'price' => 100.00,
            'quantity' => 50,
            'category' => 'vegetables',
            'accepts_bids' => true,
            'image' => UploadedFile::fake()->image('product.jpg')
        ]);

        $response->assertRedirect(route('farmer.products'));
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'farmer_id' => $this->farmer->id,
            'price' => 100.00
        ]);
    }

    public function test_farmer_can_view_products()
    {
        // Create a product directly
        Product::create([
            'farmer_id' => $this->farmer->id,
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100.00,
            'quantity' => 50,
            'category' => 'vegetables',
            'accepts_bids' => true
        ]);

        $response = $this->get(route('farmer.products'));

        $response->assertStatus(200);
        $response->assertSee('My Products');
        $response->assertSee('Test Product');
    }

    public function test_farmer_cannot_create_product_with_invalid_data()
    {
        $response = $this->post(route('farmer.products.store'), [
            'name' => '', // Empty name
            'description' => 'Test',
            'price' => -10, // Negative price
            'quantity' => 0, // Zero quantity
            'category' => ''
        ]);

        $response->assertSessionHasErrors(['name', 'price', 'quantity', 'category']);
    }
}
<?php
// database/migrations/2024_01_01_000002_create_products_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->string('category');
            $table->boolean('is_available')->default(true);
            $table->boolean('accepts_bids')->default(true);
            $table->timestamps();
            
            // ADD INDEXES FOR BETTER PERFORMANCE
            $table->index(['farmer_id', 'is_available']);
            $table->index(['category', 'is_available']);
            $table->index(['is_available', 'accepts_bids']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
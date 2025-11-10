<?php
// database/migrations/2024_01_01_000003_create_bids_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBidsTable extends Migration
{
    public function up()
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamps();
            
            // ADD INDEXES FOR BETTER PERFORMANCE
            $table->index(['product_id', 'status']);
            $table->index(['buyer_id', 'status']);
            $table->index('created_at');
            
            // ADD UNIQUE INDEX TO PREVENT DUPLICATE PENDING BIDS
            $table->unique(['product_id', 'buyer_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bids');
    }
}
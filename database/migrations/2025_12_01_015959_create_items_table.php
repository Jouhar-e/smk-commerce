<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id('iditem');
            $table->foreignId('idcategory')->constrained('categories', 'idcategory');
            $table->string('item');           // nama produk
            $table->string('path')->nullable();  // gambar
            $table->float('price');
            $table->integer('stock')->default(0);
            $table->enum('availability', ['in_stock', 'low_stock', 'out_of_stock', 'preorder'])
                ->default('in_stock');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

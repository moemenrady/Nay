<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('image');
      $table->string('hover_image');
      $table->unsignedBigInteger('collection_id');
      $table->unsignedBigInteger('color_id')->nullable();

      $table->decimal('price', 8, 2);
      $table->integer('stock')->default(0);
      $table->integer('sold_out')->default(0);
      $table->timestamps();
      $table->foreign('collection_id')->references('id')->on('collections')->onDelete('cascade');
      $table->foreign('color_id')->references('id')->on('colors')->onDelete('set null');
       $table->string('model_3d')->nullable();

    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};

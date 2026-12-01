<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Relação 1:N - uma categoria tem muitos produtos.
            // restrictOnDelete: a BD não deixa apagar uma categoria que ainda tenha produtos.
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 120)->unique();
            $table->text('description');
            $table->decimal('price', 8, 2);
            $table->unsignedInteger('pieces')->nullable();
            $table->string('dimensions', 100)->nullable();
            $table->string('image_url', 500)->nullable();   // URL da imagem (Cloudinary ou ficheiro local)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

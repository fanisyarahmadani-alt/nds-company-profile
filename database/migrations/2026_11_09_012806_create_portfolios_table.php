
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('portfolios', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')
        ->constrained('categories')
        ->cascadeOnDelete();
    $table->string('title', 200);
    $table->string('slug', 220)->unique();
    $table->string('client_name', 150)->nullable();
    $table->string('image')->nullable();
    $table->string('project_url')->nullable();
    $table->boolean('is_featured')->default(false);
    $table->text('description')->nullable();
    $table->date('project_date')->nullable();
    $table->enum('status', ['draft', 'published'])->default('published');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};

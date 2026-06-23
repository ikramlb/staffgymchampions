<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('supplement_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('product', ['preworkout', 'creatine', 'whey', 'protein']);
            $table->integer('scoops');
            $table->decimal('price_per_scoop', 8, 2);
            $table->decimal('total', 8, 2);
            $table->date('sale_date');
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('supplement_sales');
    }
};
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('cin')->unique();
            $table->string('phone');
            $table->string('address')->nullable();
            $table->enum('subscription_type', ['1','3','6','12']);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('price', 8, 2);
            $table->enum('status', ['active','expiring_soon','expired'])->default('active');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('members');
    }
};
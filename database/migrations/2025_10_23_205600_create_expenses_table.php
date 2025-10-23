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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained()->onDelete('cascade');

            // Kis user ko payment ki gayi (Agar Salary hai)
            $table->foreignId('paid_to_user_id')->nullable()->constrained('users')->onDelete('set null');

            $table->decimal('amount', 10, 2);
            $table->date('date');
            $table->string('vendor_name')->nullable(); // Jis party ko pay kiya (agar staff nahi hai)
            $table->text('notes')->nullable();

            // Optional: Kis user ne expense record kiya
            $table->foreignId('recorded_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

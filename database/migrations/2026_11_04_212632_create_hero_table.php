<?php

use App\Models\Element;
use App\Models\User;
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
        Schema::create('heroes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Element::class, 'primary_element_id')->constrained()->cascadeOnDelete();
            $table->integer('xp')->default('0');
            $table->integer('level')->default('1');
            $table->string('status')->default('idle');
            $table->timestamps();

            $table->index('user_id');
            $table->index('primary_element_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};

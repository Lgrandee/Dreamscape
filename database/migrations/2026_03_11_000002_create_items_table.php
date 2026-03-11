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
            $table->id();
            $table->string('name')->notNull();
            $table->text('description')->nullable();
            $table->enum('type', ['Wapen', 'Armor', 'Accessoire'])->notNull();
            $table->enum('rarity', ['Algemeen', 'Zeldzaam', 'Episch', 'Legendarisch'])->notNull();
            $table->integer('power')->default(0);
            $table->integer('speed')->default(0);
            $table->integer('durability')->default(0);
            $table->string('magic_property')->nullable();
            $table->integer('required_level')->default(1);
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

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
        Schema::create('magicschools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->text('description');
            $table->boolean('is_official')->default(false);
            $table->timestamps();
        });
        Schema::table('cards', function (Blueprint $table) {
            $table->foreignId('magicschool_id')->nullable()->constrained('magicschools')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magicschools');
        Schema::table('cards', function (Blueprint $table) {
            $table->dropColumn('magicschool_id');
        });
    }
};

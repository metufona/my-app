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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('source_card_id')->nullable()->constrained('cards')->nullOnDelete();
            $table->string('type');
            $table->string('name');
            $table->string('short_description')->nullable();
            $table->text('description');
            $table->integer('level');
            $table->text('casting_time');

            
            $table->text('range');
            $table->text('components');
            $table->text('duration');
            $table->text('damage');


            $table->boolean('is_official')->default(false);
            $table->timestamps();

            $table->index(['owner_user_id', 'type']);
            $table->index(['is_official', 'type']);
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};

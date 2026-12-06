<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table): void {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('title'); $table->string('property_image'); $table->text('description'); $table->string('location'); $table->decimal('price', 12, 2); $table->string('contact_number', 30); $table->timestamps(); $table->index(['created_at', 'id']);
        });
    }
    public function down(): void { Schema::dropIfExists('properties'); }
};

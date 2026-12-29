<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { public function up(): void { Schema::create('potentials', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->string('category', 80); $table->string('summary', 300)->nullable(); $table->longText('description'); $table->string('image')->nullable(); $table->string('location')->nullable(); $table->boolean('is_featured')->default(false); $table->boolean('is_published')->default(false); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('potentials'); } };

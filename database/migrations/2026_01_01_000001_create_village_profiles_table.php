<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { public function up(): void { Schema::create('village_profiles', function (Blueprint $table) { $table->id(); $table->string('village_name')->default('Desa Anjun'); $table->string('district')->default('Plered'); $table->string('regency')->default('Purwakarta'); $table->string('email')->nullable(); $table->string('website')->nullable(); $table->string('head_name')->nullable(); $table->string('welcome_title')->nullable(); $table->text('welcome_text')->nullable(); $table->longText('history')->nullable(); $table->text('vision')->nullable(); $table->longText('mission')->nullable(); $table->unsignedInteger('population_total')->nullable(); $table->unsignedInteger('population_male')->nullable(); $table->unsignedInteger('population_female')->nullable(); $table->decimal('area_hectares', 8, 2)->nullable(); $table->string('map_image')->nullable(); $table->longText('sotk_text')->nullable(); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('village_profiles'); } };

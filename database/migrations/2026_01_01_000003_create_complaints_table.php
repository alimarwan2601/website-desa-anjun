<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { public function up(): void { Schema::create('complaints', function (Blueprint $table) { $table->id(); $table->string('ticket_number')->unique(); $table->string('name'); $table->string('phone', 30); $table->string('category', 80); $table->text('message'); $table->string('attachment')->nullable(); $table->string('status')->default('Baru'); $table->text('admin_note')->nullable(); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('complaints'); } };

<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('vehicles', function (Blueprint $table): void { $table->id(); $table->string('plate_number')->unique(); $table->string('brand_model'); $table->string('vehicle_type', 20); $table->string('owner_name'); $table->string('owner_phone')->nullable(); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('vehicles'); } };

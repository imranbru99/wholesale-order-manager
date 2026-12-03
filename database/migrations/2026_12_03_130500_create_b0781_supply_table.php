<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0781_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0781_supply');
    }
};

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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer("warehouse_id")->nullable();
            $table->integer("location_id")->nullable();
            $table->string("name")->nullable();
            $table->string("quantity")->nullable();
            $table->datetime("expired_date")->nullable();
            $table->integer("created_by")->nullable();
            $table->datetime("confirm_at")->nullable();
            $table->integer("confirm_by")->nullable();
            $table->integer("updated_by")->nullable();
            $table->timestamps();
            $table->index(["warehouse_id","location_id","created_by","confirm_by"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

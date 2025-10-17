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
        Schema::create('group_modules', function (Blueprint $table) {
            $table->id();
            $table->integer("modules_id")->nullable();
            $table->integer("group_id")->nullable();
            $table->integer("create")->nullable();
            $table->integer("read")->nullable();
            $table->integer("update")->nullable();
            $table->integer("delete")->nullable();
            $table->timestamps();
            $table->integer("created_by");
            $table->index(["modules_id","group_id"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_modules');
    }
};

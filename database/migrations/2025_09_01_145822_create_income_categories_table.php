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
        Schema::create('income_categories', function (Blueprint $table) {
            $table->bigIncrements('in_cate_id');
            $table->string('in_cate_name',50)->unique();
            $table->string('in_cate_remarks',200)->nullable();
            $table->integer('in_cate_creator')->nullable();
            $table->integer('in_cate_editor')->nullable();
            $table->string('in_cate_slug',30)->nullable();
            $table->integer('in_cate_status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_categories');
    }
};

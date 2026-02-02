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
        Schema::create('category', function (Blueprint $table) {
            $table->increments("cat_id");
            $table->string("cat_title");
            $table->timestamps();
        });

        Schema::create('product', function (Blueprint $table) {
            $table->increments("id");
            $table->string("name");
            $table->LongText("description");
            $table->integer("qty");
            $table->float("price");
            $table->integer("cat_id");
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_category_product');
    }
};

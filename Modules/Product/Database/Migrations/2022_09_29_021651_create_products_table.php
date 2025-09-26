<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('material_description')->nullable();

            $table->foreignId('brands_id')->nullable()->constrained('brands')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('categorys_id')->nullable()->constrained('categorys')->onDelete('cascade')->onUpdate('cascade');

            $table->text('url_image')->nullable();

            // optional
            $table->text('image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('products');
    }
}

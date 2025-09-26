<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id')->unsigned()->nullable();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade')->onUpdate('cascade');

            $table->foreignId('inventories_id')->nullable()->constrained('inventories')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('branch_offices_id')->unsigned()->nullable();
            $table->foreign('branch_offices_id')->references('id')->on('branch_offices')->onDelete('cascade')->onUpdate('cascade');

            $table->text('folio')->nullable();
            $table->dateTime('date_created')->nullable();
            $table->text('url_file')->nullable();
            $table->text('observation')->nullable();

            $table->integer('quantity')->default(0);
            $table->decimal('sale_price', 15, 2)->default(0.00);
            $table->decimal('revenues', 15, 2)->default(0.00);
            $table->decimal('total_revenues', 15, 2)->default(0.00);
            $table->bigInteger('total_quantity')->default(0);

            $table->integer('user_created_id')->unsigned()->nullable();
            $table->foreign('user_created_id')->references('id')->on('users');

            $table->integer('user_updated_id')->unsigned()->nullable();
            $table->foreign('user_updated_id')->references('id')->on('users');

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
        Schema::dropIfExists('orders');
    }
}

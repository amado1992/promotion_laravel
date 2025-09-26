<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMovementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->nullable();
            $table->date('date')->nullable();
            $table->decimal('amount', 65, 2)->default(0.00);
            $table->decimal('balance', 65, 2)->default(0.00);
            $table->text('observation')->nullable();

            $table->bigInteger('inventory_id')->unsigned()->nullable();
            $table->foreign('inventory_id')->references('id')->on('inventories')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('motive_movement_id')->unsigned()->nullable();
            $table->foreign('motive_movement_id')->references('id')->on('motive_movements');

            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users');

            $table->bigInteger('orders_id')->unsigned()->nullable();
            $table->foreign('orders_id')->references('id')->on('orders');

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
        Schema::drop('movements');
    }
}

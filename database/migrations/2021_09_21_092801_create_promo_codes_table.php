<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromoCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('code_name')->nullable();
            $table->integer('no_of_times_per_user')->default(0);
            $table->integer('coupon_limit')->default(0);
            $table->integer('up_to')->default(0);
            $table->integer('min_cart_amt')->default(0);
            $table->string('type')->nullable();
            $table->string('additional_condition')->nullable();
            $table->datetime('start_at')->nullable();
            $table->datetime('expired_at')->nullable();
            $table->string('other_info')->nullable();
            $table->double('discount')->default(0);
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('promo_codes');
    }
}

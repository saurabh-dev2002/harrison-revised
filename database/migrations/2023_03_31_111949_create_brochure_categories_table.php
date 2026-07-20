<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrochureCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brochure_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longtext('detial')->nullable();
            $table->integer('sort_order')->default(0);
            $table->enum('is_featured', ['0', '1'])->default(0);
            $table->enum('status', ['0', '1'])->default(1);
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
        Schema::dropIfExists('brochure_categories');
    }
}

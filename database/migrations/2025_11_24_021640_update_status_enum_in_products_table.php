<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->enum('status', ['draf', 'active', 'low_stock', 'suspended'])
              ->default('active')
              ->change();
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->enum('status', ['draf', 'active', 'suspended'])
              ->default('active')
              ->change();
    });
}
};
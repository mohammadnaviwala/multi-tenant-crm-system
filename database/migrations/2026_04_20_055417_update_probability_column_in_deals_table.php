<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('deals', function (Blueprint $table) {
           
            $table->integer('probability')->default(0)->change();
        });
    }

    public function down()
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->enum('probability', [0, 10, 20, 30, 40, 50, 60, 70, 80, 90, 100])->default(0)->change();
        });
    }
};
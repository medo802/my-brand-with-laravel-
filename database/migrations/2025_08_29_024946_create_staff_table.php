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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string("name" , 55) ;
            $table->string("email" , 55) ;
            $table->integer("phone") ;
            $table->string("password" , 255) ;
            $table->string("birthday" , 55) ;
            $table->string("gender" , 55) ;
            $table->string("hireDate" , 55) ;
            $table->string("role" , 55) ;
            $table->string("department" , 55) ;
            $table->string("employmentType" , 55) ;
            $table->integer("salary") ;
            $table->string("address" , 255) ;
            $table->string("admin_image" , 255) ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};

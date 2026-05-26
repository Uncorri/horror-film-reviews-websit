<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('original_title')->nullable();    
            $table->integer('year');
            $table->string('director');
            $table->string('country')->nullable();           
            $table->integer('duration')->nullable();         
            $table->string('language')->nullable();          

            $table->string('poster_image')->nullable();
            $table->string('backdrop_image')->nullable();    
            $table->string('trailer_url')->nullable();       

            $table->string('genre')->nullable();             
            $table->string('subgenre')->nullable();          
            $table->string('age_rating')->nullable();        

            $table->text('description');
            $table->text('plot_summary')->nullable();        
            $table->string('tagline')->nullable();           

            $table->enum('status', ['published', 'draft', 'hidden'])->default('published');
            $table->boolean('featured')->default(false);    

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('films');
    }
};
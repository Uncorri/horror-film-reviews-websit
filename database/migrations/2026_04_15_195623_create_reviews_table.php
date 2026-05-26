<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id');

            $table->string('author_name');

            $table->integer('rating');                       

            $table->integer('rating_atmosphere')->nullable(); 
            $table->integer('rating_visuals')->nullable();    
            $table->integer('rating_acting')->nullable();     
            $table->integer('rating_scares')->nullable();     
            $table->integer('rating_story')->nullable();      
            $table->integer('rating_originality')->nullable();

            $table->text('content');                         
            $table->string('verdict')->nullable();           

            $table->boolean('contains_spoilers')->default(false);
            $table->enum('status', ['published', 'pending', 'hidden'])->default('published');

            $table->foreign('film_id')
                  ->references('id')
                  ->on('films')
                  ->onDelete('CASCADE')
                  ->onUpdate('CASCADE');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
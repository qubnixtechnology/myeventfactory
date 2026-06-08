<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventPagesTable extends Migration
{
    public function up()
    {
        Schema::create('event_pages', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique(); // birthday, baby-shower, naming-ceremony, rukhwat, concierge-service
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('packages')->nullable();     // [{title, subtitle, description, price, features:[]}]
            $table->json('gallery')->nullable();      // [{image, title, subtitle}]
            $table->json('testimonials')->nullable(); // [{name, location, comment, rating}]
            $table->string('status')->default('active'); // active | inactive
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('event_pages');
    }
}

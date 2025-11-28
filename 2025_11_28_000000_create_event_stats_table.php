<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventStatsTable extends Migration
{
    public function up()
    {
        Schema::create('event_stats', function (Blueprint $table) {
            $table->string('event');
            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('count')->default(0);

            $table->primary(['event', 'entity_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('event_stats');
    }
}

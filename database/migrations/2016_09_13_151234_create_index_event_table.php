<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateIndexEventTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('index_event', function(Blueprint $table)
		{
			$table->bigInteger('event_id', true)->unsigned();
			$table->string('type', 64);
			$table->string('entity', 64);
			$table->bigInteger('entity_pk')->nullable();
			$table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->text('old_data', 16777215)->nullable();
			$table->text('new_data', 16777215)->nullable();
			$table->unique(['type','entity','entity_pk'], 'UNQ_INDEX_EVENT_TYPE_ENTITY_ENTITY_PK');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('index_event');
	}

}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_types', function (Blueprint $table) {
            $table->id();
            $table->string('type_name')->nullable();
            $table->timestamps();
        });

        DB::table('user_types')->insert([
            ['type_name' => 'Teknik', 'created_at' => now(), 'updated_at' => now()],
            ['type_name' => 'Yazılım', 'created_at' => now(), 'updated_at' => now()],
            ['type_name' => 'Satış', 'created_at' => now(), 'updated_at' => now()],
            ['type_name' => 'Muhasebe', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_types');
    }
}

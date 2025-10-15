<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConverterSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('converter_settings', function (Blueprint $table) {
            $table->id();
            $table->string('theme');
            $table->string('source_db'); // Kaynak veritabanı
            $table->string('te_db'); // Hedef veritabanı
            $table->string('image_folder'); // Görsel klasörü
            $table->string('image_folder_last'); // Görsel klasörünün son durumu
            $table->string('data_folder'); // Veri klasörü
            $table->string('data_folder_last'); // Veri klasörünün son durumu
            $table->string('common_folder'); // Ortak klasör
            $table->timestamps(); // Oluşturulma ve güncellenme zamanları
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('converter_settings');
    }
}

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('converter_data', function (Blueprint $table) {
            $table->id();
            $table->string('theme');
            $table->string('old_db_name', 50); 
            $table->string('new_db_name', 50);  
            $table->string('url', 50); 
            $table->string('image');
            $table->string('reporter');
            $table->string('reporterReportage');
            $table->string('video');
            $table->integer('bik_category_id')->nullable();
            $table->integer('archive')->nullable();
            $table->text('archive_datetime')->nullable();
            $table->integer('user_id')->nullable();
            $table->softDeletes();
            $table->timestamps(); 
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('converter_data');
    }
};

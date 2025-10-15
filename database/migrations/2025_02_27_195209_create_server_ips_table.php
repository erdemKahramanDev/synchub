<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateServerIpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       
        Schema::create('server_ips', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('ip_address')->unique();
            
        });

       
        DB::table('server_ips')->insert([
            ['name' => 'New-Cyber-Vds-10', 'ip_address' => '46.235.12.105'],
            ['name' => 'New-Cyber-Vds-03', 'ip_address' => '46.235.12.100'],
            ['name' => 'New-Cyber-Vds-09', 'ip_address' => '46.235.12.104'],
            ['name' => 'New-Cyber-Vds-08', 'ip_address' => '46.235.12.103'],
            ['name' => 'New-Cyber-Vds-07', 'ip_address' => '46.235.12.102'],
            ['name' => 'New-Cyber-Vds-11', 'ip_address' => '46.235.12.106'],
            ['name' => 'Cyber-Vds-242', 'ip_address' => '188.132.238.242'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('server_ips');
    }
}

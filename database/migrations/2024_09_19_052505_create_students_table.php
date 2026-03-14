<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->string('gender')->nullable();
            $table->string('agentname')->nullable();
            $table->string('agentmobile')->nullable();
            $table->string('visa')->nullable();
            $table->string('psp_status')->nullable();
            $table->date('status_date')->nullable();
            // $table->string('country')->nullable();
            $table->string('country_id')->nullable();
            // $table->string('university')->nullable();
            $table->string('university_id')->nullable();
            // $table->string('course')->nullable();
            $table->string('course_id')->nullable();
            $table->string('ttotal')->nullable();
            $table->string('treceived')->nullable();
            $table->string('tbalance')->nullable();
            $table->string('tremark')->nullable();
            $table->string('ctotal')->nullable();
            $table->string('creceived')->nullable();
            $table->string('cbalance')->nullable();
            $table->string('cremark')->nullable();
            $table->string('ototal')->nullable();
            $table->string('oreceived')->nullable();
            $table->string('obalance')->nullable();
            $table->string('oremark')->nullable();
            $table->string('photo')->default('default.jpg')->nullable();
            $table->string('aadhaar')->default('default.jpg')->nullable();
            $table->string('marksheet')->default('default.jpg')->nullable();
            $table->string('neet')->default('default.jpg')->nullable();
            $table->string('invitation')->default('default.jpg')->nullable();
            $table->string('other')->default('default.jpg')->nullable();
            $table->string('photo1')->nullable();
            $table->string('aadhaar1')->nullable();
            $table->string('marksheet1')->nullable();
            $table->string('neet1')->nullable();
            $table->string('invitation1')->nullable();
            $table->string('other1')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

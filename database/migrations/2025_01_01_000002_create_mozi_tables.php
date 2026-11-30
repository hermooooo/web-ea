<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('cim', 255);
            $table->integer('ev');
            $table->integer('hossz');
        });

        Schema::create('mozi', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('nev', 255);
            $table->string('varos', 100);
            $table->integer('ferohely');
        });

        Schema::create('eloadas', function (Blueprint $table) {
            $table->id();
            $table->integer('filmid');
            $table->integer('moziid');
            $table->date('datum');
            $table->integer('nezoszam');
            $table->integer('bevetel');

            $table->foreign('filmid')->references('id')->on('film')->onDelete('cascade');
            $table->foreign('moziid')->references('id')->on('mozi')->onDelete('cascade');
        });

        Schema::create('uzenetek', function (Blueprint $table) {
            $table->id();
            $table->string('nev', 100);
            $table->string('email', 150);
            $table->string('targy', 200);
            $table->text('uzenet');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uzenetek');
        Schema::dropIfExists('eloadas');
        Schema::dropIfExists('mozi');
        Schema::dropIfExists('film');
    }
};

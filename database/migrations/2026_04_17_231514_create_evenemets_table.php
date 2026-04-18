<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();

            // infos événement
            $table->string('titre');
            $table->text('description')->nullable();
            $table->dateTime('date_evenement');

            // relations
            $table->foreignId('organisation_id')->constrained()->onDelete('cascade');
            $table->foreignId('type_evenement_id')->constrained()->onDelete('cascade');
            $table->foreignId('salle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // timestamps UNE SEULE FOIS
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Si la tabla no existe, la crea. Si existe, le añade las columnas.
        if (!Schema::hasTable('universes')) {
            Schema::create('universes', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('company');
                $table->string('age');
                $table->timestamps();
            });
        } else {
            Schema::table('universes', function (Blueprint $table) {
                if (!Schema::hasColumn('universes', 'name')) $table->string('name');
                if (!Schema::hasColumn('universes', 'company')) $table->string('company');
                if (!Schema::hasColumn('universes', 'age')) $table->string('age');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('universes');
    }
};
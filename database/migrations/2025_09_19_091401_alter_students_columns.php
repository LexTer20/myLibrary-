<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Widen studentNumber to 12 and allow nullable fields
            $table->string('studentNumber', 12)->change();
            $table->string('mi', 2)->nullable()->change();
            $table->string('email', 150)->nullable()->change();
            $table->string('contactNumber', 20)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Revert to previous definitions
            $table->string('studentNumber', 9)->change();
            $table->string('mi', 2)->nullable(false)->change();
            $table->string('email', 150)->nullable(false)->change();
            $table->string('contactNumber', 20)->nullable(false)->change();
        });
    }
};

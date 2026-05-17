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
        Schema::create('student_timetables', function 
(Blueprint $table) { 
            $table->bigIncrements('id'); 
            $table->unsignedbigInteger('user_id')->nullable(); 
            $table->unsignedbigInteger('subject_id')->nullable(); 
            $table->unsignedbigInteger('day_id')->nullable(); 
            $table->unsignedbigInteger('hall_id')->nullable(); 
            $table->unsignedbigInteger('lecturer_group_id')->nullable(); 
            $table->string('time_from')->nullable(); 
            $table->string('time_to')->nullable(); 
            $table->timestamps(); 
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_timetables');
    }
};

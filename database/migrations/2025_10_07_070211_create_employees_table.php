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
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id');
            $table->string('first_name', 20);
            $table->string('last_name', 25)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('phone_number', 20);
            $table->date('hire_date')->nullable();
            $table->unsignedBigInteger('job_id');
            $table->decimal('salary', 8, 2)->nullable();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('department_id');
            $table->timestamps();

            $table->foreign('job_id')
                  ->references('job_id')
                  ->on('jobs')
                  ->onDelete('cascade');

            $table->foreign('manager_id')
                  ->references('employee_id')
                  ->on('employees')
                  ->onDelete('set null');

            $table->foreign('department_id')
                  ->references('department_id')
                  ->on('departments')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
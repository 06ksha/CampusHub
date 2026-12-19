
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Personal Information
            $table->string('username')->nullable()->after('name');
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();

            // Academic Information
            $table->string('student_id')->nullable()->unique();
            $table->string('faculty')->nullable();
            $table->string('department')->nullable();
            $table->string('academic_year')->nullable();
            $table->string('semester')->nullable();
            $table->string('batch')->nullable();
            $table->string('section')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropUnique(['student_id']);

            $table->dropColumn([
                'username',
                'dob',
                'gender',
                'phone',
                'photo',
                'student_id',
                'faculty',
                'department',
                'academic_year',
                'semester',
                'batch',
                'section',
            ]);

        });
    }
};

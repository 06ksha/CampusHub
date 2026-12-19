
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pending_student_registrations', function (Blueprint $table) {
            $table->id();

            $table->string('email')->unique();

            // Temporarily stores the submitted student details
            $table->json('registration_data');

            // Stores a hashed OTP, never the plain OTP
            $table->string('otp_hash');

            // OTP expiration time
            $table->timestamp('expires_at');

            // Tracks incorrect OTP attempts
            $table->unsignedTinyInteger('attempts')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_student_registrations');
    }
};

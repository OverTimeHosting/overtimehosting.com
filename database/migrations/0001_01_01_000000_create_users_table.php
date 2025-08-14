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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Full name of the user');
            $table->string('email')->unique()->comment('Unique email address');
            $table->timestamp('email_verified_at')->nullable()->comment('Timestamp when the email was verified');
            $table->string('password')->comment('Hashed password');
            $table->rememberToken()->comment('Token for "remember me" functionality');
            $table->string('profile_picture')->nullable()->comment('Path to the user\'s profile picture');
            $table->enum('rank', ['Basic', 'PRO', 'Expert'])->default('Basic')->comment('User rank indicating their subscription level');
            $table->string('country', 100)->nullable()->comment('User\'s country of residence');
            $table->string('city', 100)->nullable()->comment('User\'s city of residence');
            $table->text('address')->nullable()->comment('Detailed address');
            $table->string('phone_number', 15)->nullable()->comment('User\'s phone number');
            $table->timestamps();
            $table->foreignId('current_team_id')->nullable();
            $table->softDeletes()->comment('Soft delete column for user records');
        });


        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

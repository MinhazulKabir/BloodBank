<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('profile_picture')->nullable();
            $table->string('name')->index();
            $table->string('phone_number')->index();
            $table->string('email')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('blood_group', 16)->index();
            $table->string('status', 20)->default('available')->index();
            $table->date('last_donation')->nullable();
            $table->string('location')->index();
            $table->text('details_information')->nullable();
            $table->timestamps();
            $table->softDeletes()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};

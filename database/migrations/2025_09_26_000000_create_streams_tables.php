<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function(Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role',['host','guest'])->default('guest');
            $table->timestamps();
        });

        Schema::create('streams', function(Blueprint $table){
            $table->id();
            $table->foreignId('host_id')->constrained('users');
            $table->string('title');
            $table->enum('type',['live','pre-recorded'])->default('live');
            $table->string('video_path')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('status',['pending','live','ended'])->default('pending');
            $table->timestamps();
        });

        Schema::create('stream_participants', function(Blueprint $table){
            $table->id();
            $table->foreignId('stream_id')->constrained('streams');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamp('joined_at')->useCurrent();
        });
    }

    public function down(): void {
        Schema::dropIfExists('stream_participants');
        Schema::dropIfExists('streams');
        Schema::dropIfExists('users');
    }
};

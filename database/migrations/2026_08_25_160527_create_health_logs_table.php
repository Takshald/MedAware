<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_logs', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
            
            $table->string('disease');
            $table->text('symptoms')->nullable();
            $table->string('risk_level')->nullable();
            $table->string('risk_score')->nullable();
            $table->text('recommendation')->nullable();
            $table->boolean('emergency')->default(false);
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('risk_level');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_logs');
    }
};
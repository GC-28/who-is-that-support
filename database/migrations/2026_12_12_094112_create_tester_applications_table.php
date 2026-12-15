<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tester_applications', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email');
            $table->string('player_name');
            $table->string('platform');
            $table->string('experience');
            $table->text('reason');

            // 0: 未確認 1: 確認中 2: 採用 3: 不採用
            $table->unsignedTinyInteger('status')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tester_applications');
    }
};

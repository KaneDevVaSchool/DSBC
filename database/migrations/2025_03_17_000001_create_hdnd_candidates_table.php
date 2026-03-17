<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Danh sách ứng cử viên HĐND cấp tỉnh
     */
    public function up(): void
    {
        Schema::create('hdnd_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('province')->nullable();
            $table->string('party')->nullable();
            $table->string('constituency', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('detail_url', 767)->nullable();
            $table->string('candidate_id', 100)->nullable();
            $table->string('candidate_uuid', 100)->nullable();
            $table->string('position', 500)->nullable();
            $table->string('birthdate', 50)->nullable();
            $table->string('hometown', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('detail_url');
            $table->index('province');
            $table->index('candidate_id');
            $table->index('candidate_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hdnd_candidates');
    }
};

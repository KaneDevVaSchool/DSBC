<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Danh sách ứng cử viên HĐND cấp xã
     */
    public function up(): void
    {
        Schema::create('hdnd_xa_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_uuid', 100);
            $table->string('detail_url', 767)->nullable();
            $table->string('province')->nullable();
            $table->string('constituency', 500)->nullable();
            $table->string('name')->nullable();
            $table->string('birthdate', 50)->nullable();
            $table->string('position', 500)->nullable();
            $table->string('hometown', 500)->nullable();
            $table->string('gender', 50)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('ethnic', 100)->nullable();
            $table->string('religion', 100)->nullable();
            $table->string('current_address', 500)->nullable();
            $table->string('education')->nullable();
            $table->string('foreign_lang')->nullable();
            $table->string('degree')->nullable();
            $table->string('party_theory')->nullable();
            $table->string('professional', 500)->nullable();
            $table->string('work_place', 500)->nullable();
            $table->string('party_join_date', 50)->nullable();
            $table->string('qh_rep')->nullable();
            $table->string('hdnd_rep')->nullable();
            $table->string('image_url', 1000)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique('candidate_uuid');
            $table->index('province');
            $table->index('constituency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hdnd_xa_candidates');
    }
};

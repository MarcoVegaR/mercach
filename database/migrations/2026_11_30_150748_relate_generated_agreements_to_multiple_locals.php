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
        Schema::table('generated_agreements', function (Blueprint $table) {
            $table->foreignId('local_id')->nullable()->change();
        });
        Schema::create('generated_agreement_local', function (Blueprint $table) {
            $table->foreignId('generated_agreement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('local_id')->constrained()->restrictOnDelete();
            $table->index('local_id');
            $table->primary(['generated_agreement_id', 'local_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('generated_agreements', function (Blueprint $table) {
            $table->foreignId('local_id')->nullable(false)->change();
        });
        Schema::dropIfExists('generated_agreement_local');
    }
};

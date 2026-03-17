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
    Schema::create('audit_requests', function (Blueprint $table) {
        $table->id();
        $table->string('website_url');
        $table->string('email')->nullable();
        $table->string('name')->nullable();
        $table->string('phone')->nullable();
        $table->enum('status', ['pending','scanning','completed','contacted'])->default('pending');
        $table->integer('health_score')->nullable();
        $table->json('issues_found')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_requests');
    }
};

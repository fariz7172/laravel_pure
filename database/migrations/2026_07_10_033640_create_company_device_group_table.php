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
        Schema::create('company_device_group', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('device_group_id');
            $table->timestamps();
            
            // Foreign keys can be added if needed, but since we are modifying an existing schema 
            // that might not have standard foreign keys, simple indexes might suffice.
            $table->index('company_id');
            $table->index('device_group_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_device_group');
    }
};

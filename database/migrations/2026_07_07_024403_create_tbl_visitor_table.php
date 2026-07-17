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
        Schema::create('tbl_visitor', function (Blueprint $table) {
            $table->id('visitor_id');
            $table->enum('identity_type', ['KTP', 'SIM', 'PASSPORT'])->default('KTP');
            $table->string('identity_no', 50)->unique();
            $table->string('full_name', 200);
            $table->string('phone_number', 30)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->timestamp('created_date')->useCurrent();
            $table->timestamp('updated_date')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_visitor');
    }
};

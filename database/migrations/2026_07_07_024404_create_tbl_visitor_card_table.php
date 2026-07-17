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
        Schema::create('tbl_visitor_card', function (Blueprint $table) {
            $table->id('card_id');
            $table->string('card_number', 50)->unique();
            $table->string('rfid_code', 100)->nullable();
            $table->enum('status', ['AVAILABLE', 'IN_USE', 'LOST'])->default('AVAILABLE');
            $table->timestamp('created_date')->useCurrent();
            $table->timestamp('updated_date')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_visitor_card');
    }
};

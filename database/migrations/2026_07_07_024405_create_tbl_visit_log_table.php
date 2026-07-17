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
        Schema::create('tbl_visit_log', function (Blueprint $table) {
            $table->id('visit_id');
            $table->foreignId('visitor_id')->constrained('tbl_visitor', 'visitor_id')->onDelete('cascade');
            $table->integer('company_id'); // We assume tbl_company is created from SQL dump
            $table->integer('purpose_id')->nullable();
            $table->foreignId('card_id')->nullable()->constrained('tbl_visitor_card', 'card_id')->onDelete('set null');
            $table->string('host_name', 100)->nullable();
            $table->dateTime('check_in_time')->useCurrent();
            $table->dateTime('check_out_time')->nullable();
            $table->boolean('identity_held')->default(true);
            $table->enum('status', ['CHECKED_IN', 'CHECKED_OUT', 'CANCELLED'])->default('CHECKED_IN');
            $table->text('notes')->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamp('created_date')->useCurrent();
            $table->timestamp('updated_date')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_visit_log');
    }
};

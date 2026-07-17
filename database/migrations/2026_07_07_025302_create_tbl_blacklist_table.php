<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_blacklist', function (Blueprint $table) {
            $table->id('blacklist_id');
            $table->enum('identity_type', ['KTP','SIM','PASSPORT','OTHER']);
            $table->string('identity_no', 50);
            $table->string('visitor_name', 200)->nullable();
            $table->string('reason', 500)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('created_by')->nullable();
            $table->timestamp('created_date')->useCurrent();
            $table->timestamp('updated_date')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['identity_type', 'identity_no'], 'uk_blacklist');
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_blacklist');
    }
};

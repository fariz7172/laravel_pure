<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_user', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('username', 100)->unique();
            $table->string('password', 255);
            $table->string('full_name', 200);
            $table->string('email', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->enum('user_type', ['ADMIN','USER'])->default('USER');
            $table->json('bactive')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_date')->useCurrent();
            $table->timestamp('updated_date')->useCurrent()->useCurrentOnUpdate();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_user');
    }
};

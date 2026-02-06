<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facebook_ad_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('facebook_id')->unique(); // ID tài khoản quảng cáo trên Facebook (act_xxx)
            $table->string('facebook_user_id')->nullable(); // ID user Facebook sở hữu / có quyền
            $table->string('account_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('account_status')->nullable();
            $table->string('currency', 16)->nullable();
            $table->json('data')->nullable(); // lưu full payload để sau tra cứu thêm
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facebook_ad_accounts');
    }
};



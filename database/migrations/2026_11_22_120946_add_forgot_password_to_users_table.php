<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('forgot_password_requested')->default(false)->after('must_change_password');
            $table->string('forgot_password_note')->nullable()->after('forgot_password_requested');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['forgot_password_requested', 'forgot_password_note']);
        });
    }
};
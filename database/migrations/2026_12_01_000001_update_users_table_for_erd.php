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
        Schema::table('users', function (Blueprint $table): void {
            $table->renameColumn('name', 'full_name');
            $table->renameColumn('password', 'password_hash');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone_number')->default('')->after('password_hash');
            $table->enum('role', ['customer', 'admin'])->default('customer')->after('phone_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['phone_number', 'role']);
            $table->renameColumn('full_name', 'name');
            $table->renameColumn('password_hash', 'password');
        });
    }
};

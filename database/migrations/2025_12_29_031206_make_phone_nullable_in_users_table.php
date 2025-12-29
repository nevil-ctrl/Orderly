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
        // Для SQLite нужно использовать DB::statement для изменения колонки с уникальным индексом
        if (Schema::hasColumn('users', 'phone')) {
            try {
                // Попытка удалить уникальный индекс
                \Illuminate\Support\Facades\DB::statement('DROP INDEX IF EXISTS users_phone_unique');
            } catch (\Exception $e) {
                // Игнорируем ошибку, если индекс не существует или не может быть удален
            }
            
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable(false)->change();
            }
        });
    }
};

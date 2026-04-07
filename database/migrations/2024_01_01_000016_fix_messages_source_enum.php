<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE messages MODIFY COLUMN source ENUM('faq', 'gemini', 'groq', 'system') NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE messages MODIFY COLUMN source ENUM('faq', 'gemini', 'system') NULL");
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->string('flow')->nullable()->after('welcomed');       // nom du flow actif ex: 'delivery'
            $table->string('flow_step')->nullable()->after('flow');      // étape courante
            $table->json('flow_data')->nullable()->after('flow_step');   // données collectées
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['flow', 'flow_step', 'flow_data']);
        });
    }
};

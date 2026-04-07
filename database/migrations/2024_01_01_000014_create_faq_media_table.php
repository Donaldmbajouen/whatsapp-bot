<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faq_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faq_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['image', 'video', 'audio', 'location']);
            $table->string('path')->nullable();      // fichier uploadé local
            $table->string('url')->nullable();       // lien externe
            $table->string('caption')->nullable();   // légende optionnelle
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('location_name')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Champ welcomed sur conversations pour le message d'accueil
        Schema::table('conversations', function (Blueprint $table) {
            $table->boolean('welcomed')->default(false)->after('chat_id');
        });

        // Champ welcome sur business_context
        Schema::table('business_context', function (Blueprint $table) {
            $table->string('welcome_message')->nullable()->after('extra_info');
            $table->string('welcome_voice_path')->nullable()->after('welcome_message');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_media');
        Schema::table('conversations', fn($t) => $t->dropColumn('welcomed'));
        Schema::table('business_context', fn($t) => $t->dropColumn(['welcome_message', 'welcome_voice_path']));
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessContext extends Model
{
    protected $table = 'business_context';

    protected $fillable = [
        'business_name',
        'description',
        'menu',
        'hours',
        'location',
        'extra_info',
    ];

    /**
     * Retourne le contexte formaté pour Gemini
     */
    public function toPromptContext(): string
    {
        return implode("\n", array_filter([
            "Nom du restaurant : {$this->business_name}",
            $this->description ? "Description : {$this->description}" : null,
            $this->menu ? "Menu / Carte :\n{$this->menu}" : null,
            $this->hours ? "Horaires : {$this->hours}" : null,
            $this->location ? "Adresse / Localisation : {$this->location}" : null,
            $this->extra_info ? "Informations supplémentaires : {$this->extra_info}" : null,
        ]));
    }
}

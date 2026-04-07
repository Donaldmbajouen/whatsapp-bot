<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaqMedia extends Model
{
    protected $table = 'faq_media';

    protected $fillable = [
        'faq_id', 'type', 'path', 'url', 'caption',
        'latitude', 'longitude', 'location_name', 'sort_order',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function faq()
    {
        return $this->belongsTo(Faq::class);
    }

    /**
     * Retourne l'URL publique du fichier (uploadé ou externe)
     */
    public function getPublicUrl(): ?string
    {
        if ($this->url) return $this->url;
        if ($this->path) return asset('storage/' . $this->path);
        return null;
    }
}

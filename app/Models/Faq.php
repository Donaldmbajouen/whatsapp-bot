<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question', 'answer', 'embedding', 'active'];

    protected $casts = [
        'embedding' => 'array',
        'active' => 'boolean',
    ];

    public function media()
    {
        return $this->hasMany(FaqMedia::class)->orderBy('sort_order');
    }
}

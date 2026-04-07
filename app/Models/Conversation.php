<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['phone_number', 'chat_id', 'welcomed', 'flow', 'flow_step', 'flow_data'];

    protected $casts = [
        'welcomed' => 'boolean',
        'flow_data' => 'array',
    ];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function isInFlow(): bool
    {
        return !empty($this->flow);
    }

    public function setFlowData(string $key, mixed $value): void
    {
        $data = $this->flow_data ?? [];
        $data[$key] = $value;
        $this->update(['flow_data' => $data]);
    }

    public function clearFlow(): void
    {
        $this->update(['flow' => null, 'flow_step' => null, 'flow_data' => null]);
    }
}

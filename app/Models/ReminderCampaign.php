<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderCampaign extends Model
{
    protected $fillable = [
        'method',
        'total',
        'success',
        'failed',
        'skipped',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function recipients()
    {
        return $this->hasMany(ReminderRecipient::class, 'campaign_id');
    }
}
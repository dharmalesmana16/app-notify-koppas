<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderRecipient extends Model
{
    protected $fillable = [
        'campaign_id',
        'kd_krd',
        'kd_cust',
        'no_hp',
        'message',
        'status',
        'sent_at',
        'success_at',
        'error_message',
        'fonnte_id',
        'fonnte_stateid',
        'fonnte_status',
        'fonnte_state',
        'fonnte_response',
        'delivery_response',
        'attempts',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'success_at' => 'datetime',
            'fonnte_response' => 'array',
            'delivery_response' => 'array',
        ];
    }


    public function campaign()
    {
        return $this->belongsTo(ReminderCampaign::class, 'campaign_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppMessage extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_messages';
    
    protected $fillable = [
        'instance_id',
        'event_type',
        'message_id',
        'remote_jid',
        'from_me',
        'message_timestamp',
        'push_name',
        'broadcast',
        'status',
        'message_content',
        'message_type',
        'key_data',
        'update_data',
        'message_data',
        'context_info',
        'created_at',
        'updated_at'
    ];
    
    protected $casts = [
        'key_data' => 'array',
        'update_data' => 'array',
        'message_data' => 'array',
        'context_info' => 'array',
        'from_me' => 'boolean',
        'broadcast' => 'boolean',
    ];
    
    public function contact()
    {
        return $this->belongsTo(WhatsAppContact::class, 'remote_jid', 'contact_id');
    }
}
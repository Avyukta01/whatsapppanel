<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppContact extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_contacts';
    
    protected $fillable = [
        'instance_id',
        'contact_id',
        'notify',
        'verified_name',
        'created_at',
        'updated_at'
    ];
    
    public function messages()
    {
        return $this->hasMany(WhatsAppMessage::class, 'remote_jid', 'contact_id');
    }
    
    public function lastMessage()
    {
        return $this->hasOne(WhatsAppMessage::class, 'remote_jid', 'contact_id')
            ->latest('message_timestamp');
    }
}
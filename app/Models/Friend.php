<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    use HasFactory;
    protected $fillable = ["sender_id", "receiver_id", "status"];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // المستخدم اللي استلم الطلب
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function getFriendUserAttribute()
    {
        return $this->sender_id == auth()->id()
            ? $this->receiver
            : $this->sender;
    }
}

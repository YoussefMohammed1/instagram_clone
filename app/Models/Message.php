<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $fillable = ["message_text", "User_One", "User_Two", "sender_id"];

    public function userOne()
    {
        return $this->belongsTo(User::class, 'User_One');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'User_Two');
    }
}

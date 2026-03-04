<?php

namespace App\Http\Livewire;

use App\Models\Friend;
use App\Models\Message;
use App\Models\User;
use Livewire\Component;

class Chat extends Component
{

    public $messageText;
    public $activeChat = null;

    public function render()
    {
        $messages = collect();

        if ($this->activeChat) {
            $messages = Message::with(['userOne', 'userTwo'])
                ->where(function ($query) {
                    $query->where('User_One', auth()->id())
                        ->where('User_Two', $this->activeChat);
                })
                ->orWhere(function ($query) {
                    $query->where('User_One', $this->activeChat)
                        ->where('User_Two', auth()->id());
                })
                ->orderBy('id', 'asc')
                ->get();
        }

        $friends = Friend::with(['sender', 'receiver'])
            ->where('sender_id', auth()->id())
            ->orWhere('receiver_id', auth()->id())
            ->get();

        return view('livewire.chat', compact('messages', 'friends'));
    }

    public function sendMessage()
    {
        Message::create([
            'User_One' => auth()->user()->id,
            'User_Two' => $this->activeChat,
            'sender_id' => auth()->user()->id,
            "message_text" => $this->messageText
        ]);

        $this->messageText = "";
    }


    public function setActiveChat($id)
    {
        $this->activeChat = $id;
    }
}

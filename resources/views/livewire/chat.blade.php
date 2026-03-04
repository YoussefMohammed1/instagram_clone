<div wire:poll.3s>
    <div class="container main_chat {{ $activeChat ? 'show_chat' : '' }}">
    <!-- Friends list -->
    <div class="left_side">
        @foreach ($friends as $friend)
            <div class="friends_name" wire:click="setActiveChat({{ $friend->friend_user->id }})">
                {{ $friend->friend_user->name }}
            </div>
        @endforeach
    </div>

    <!-- Right side / Chat -->
    <div class="right_side">
        @if($activeChat)
            <!-- Back arrow for mobile -->
            <div class="back_arrow" wire:click="$set('activeChat', null)" style="cursor: pointer">
                <span>&larr;</span> back
            </div>

            <div class="chat_content">
                <div class="chat">
                    @forelse($messages as $message)
                        @if($message->sender_id == auth()->id())
                            <div class="outgoing_msg">
                                <div class="sent_msg">
                                    <p>{{ $message->message_text }}</p>
                                </div>
                            </div>
                        @else
                            <div class="incoming_msg">
                                <div class="received_msg">
                                    <p>{{ $message->message_text }}</p>
                                </div>
                            </div>
                        @endif
                    @empty
                        <h5 style="text-align:center;color:red">لا توجد رسائل</h5>
                    @endforelse
                </div>

                <div class="type_msg">
                    <form wire:submit.prevent="sendMessage" class="send_message_form">
                        <input wire:model.defer="messageText" type="text" class="write_msg form-control"
                               placeholder="اكتب رسالتك" />
                        <button type="submit" class="btn btn-primary">ارسال</button>
                    </form>
                </div>
            </div>
        @else
            <h4 style="text-align:center">اختر صديق لبدء المحادثة</h4>
        @endif
    </div>
</div>
</div>

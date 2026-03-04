@php
    $sentRequest = \App\Models\Friend::where('sender_id', auth()->id())
        ->where('receiver_id', $user->id)
        ->where('status', 'pending')
        ->exists();

    $receivedRequest = \App\Models\Friend::where('sender_id', $user->id)
        ->where('receiver_id', auth()->id())
        ->where('status', 'pending')
        ->exists();

    $friendExists = \App\Models\Friend::where(function($q) use ($user) {
        $q->where('sender_id', auth()->id())
        ->where('receiver_id', $user->id)
        ->orWhere(function($q2) use ($user) {
            $q2->where('sender_id', $user->id)
                ->where('receiver_id', auth()->id());
        });
    })->where('status', 'accepted')->exists();
@endphp

<div class="profile-info">
    <div class="img">
        <img src="{{asset('users/' . $user->userProfile->profile_img)}}" alt="">
    </div>
    <div class="info">
        <div class="name">
            <div>{{$user->fullname}}</div>
            <i class="fa fa-qrcode qr"></i>


        </div>

        <div class="qrcode-container">
            <div class="qrcode">
                <span class="close">X</span>

                <div class="qr">
                    {!! QrCode::size(200)->margin(2)->generate(route('profile', $user->name)) !!}
                </div>



                <span class = 'logo'>{{$user->fullname}}</span>

            </div>
        </div>
        <div class="nums">
            <a href="">
                <div class="number">{{ \App\Models\Post::where("user_id", $user->id)->count() }}</div>
                <div class="title">Posts</div>
            </a>
            <a href="{{ ($user->userProfile->privacy == 'public' || $friendExists || auth()->id() == $user->id)
           ? route('friend.show', $user->name)
           : '#' }}">
                    @php
                        $friendCount = 0;

                        $friendCount = \App\Models\Friend::where(function($q) use ($user) {
                                $q->where('sender_id', $user->id)
                                ->orWhere('receiver_id', $user->id);
                            })
                            ->where('status', 'accepted')
                            ->count();
                    @endphp
                <div class="number">{{ $friendCount }}</div>
                <div class="title">Friends</div>
            </a>
            @if (auth()->id() == $user->id)
                <a href="{{route('request.show', $user->name)}}">
                        @php
                            $requestCount = 0;

                        $requestCount = \App\Models\Friend::where('receiver_id', auth()->id())
                            ->where('sender_id', '!=', auth()->id())
                            ->where('status', 'pending')
                            ->count();
                        @endphp
                    <div class="number">{{ $requestCount }}</div>
                    <div class="title">Requests</div>
                </a>
            @else
            <a href="{{ ($user->userProfile->privacy == 'public' || $friendExists || auth()->id() == $user->id)
           ? route('friend.mutuals', $user->name)
           : '#' }}">

                    <div class="number">{{ $mutualFriendsCount }}</div>
                    <div class="title">Mutuals</div>
                </a>
            @endif

        </div>
        <div class="bio">
            {{$user->userProfile->bio}}
        </div>
        <div class="edit">
            @if (auth()->check() && auth()->user()->name == $user->name)
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a class="btn btn-danger" href="{{route('logout')}}" onclick="event.preventDefault();
                                            this.closest('form').submit();">Logout</a>

                </form>

            @else



                <div class="control">

                    <button class="add btn btn-primary" data-id="{{$user->id}}" data-action="add" style="{{ $friendExists || $sentRequest || $receivedRequest ? 'display:none;' : '' }}">
                        Add Friend
                    </button>

                    <button class="cancel btn btn-secondary" data-id="{{$user->id}}" data-action="cancel" style="{{ $sentRequest ? '' : 'display:none;' }}">
                        Cancel Request
                    </button>

                    @if($receivedRequest)
                        <button class="btn btn-success" disabled>
                            You have a request from {{$user->name}}
                        </button>
                    @endif

                    @if($friendExists)
                        <button class="btn btn-info" disabled>
                            Friends
                        </button>
                    @endif

                </div>

            @endif
        </div>
    </div>
</div>





<script>
    let control_buttons = document.querySelectorAll(".control button");
    let request_url = "{{route('friend.store', ':id')}}"

    control_buttons.forEach((btn) => {
        btn.addEventListener("click", function() {
            let action = btn.dataset.action;
            sendFriendRequest(this, action);
        });
    });

    function sendFriendRequest(btn, action) {
        let id = btn.dataset.id;

        fetch(`${request_url.replace(":id", id)}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ action: action })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {

                let parent = btn.closest(".control");
                let addBtn = parent.querySelector(".add");
                let cancelBtn = parent.querySelector(".cancel");

                if (action === "add") {
                    addBtn.style.display = "none";
                    cancelBtn.style.display = "block";
                } else if (action === "cancel") {
                    cancelBtn.style.display = "none";
                    addBtn.style.display = "block";
                }
            }

            if (data.error) {
                alert(data.error);
            }
        })
        .catch(err => console.error(err));
    }
</script>

@extends('mineLayout.template')

@section('title', "Requests")


@section('content')

    <h1 class="friends_title">Requests</h1>

    <div class="friends">

        @if ($requests->isNotEmpty())
            @foreach ($requests as $request)
                @if (auth()->user()->name !== $request->sender->name)


                    <div class="friend">
                        <a href="{{route('profile', $request->sender->name)}}" class="img">
                            <img src="{{asset("users/" . $request->sender->userProfile->profile_img)}}" alt="">
                        </a>
                        <div class="name">
                            <a href="{{route('profile', $request->sender->name)}}">{{$request->sender->fullname}}</a>
                            <div class="friend_button">
                                <button class="confirm btn btn-primary" data-id="{{$request->sender_id}}" data-action="confirm">Confirm</button>
                                <button class="cancel btn btn-danger" data-id="{{$request->sender_id}}" data-action="cancel">Cancel</button>

                            </div>

                            <div class="friend_info">Requests</div>
                        </div>
                    </div>


                @endif
            @endforeach

        @else

            <div class="alert alert-danger w-100">There Is No Requests Exist</div>

        @endif



    </div>



<script>

 let friend_buttons = document.querySelectorAll(".friend_button button");

friend_buttons.forEach((btn) => {
    btn.addEventListener("click", function() {
        let action = btn.dataset.action;
        acceptOrCancelRequest(this, action);
    });
});

function acceptOrCancelRequest(btn, action) {
    let id = btn.dataset.id;

    fetch(`/graduation/public/accept_cancel_request/${id}`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            "Accept": "application/json",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ action: action })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let parent = btn.closest(".friend");

            if (action === "confirm") {
                let infoDiv = parent.querySelector(".friend_info");
                if(infoDiv) infoDiv.textContent = "Friends";

                let buttonsDiv = parent.querySelector(".friend_button");
                if(buttonsDiv) buttonsDiv.style.display = "none";

            } else if (action === "cancel") {
                parent.remove();
            }
        }

        if (data.error) {
            alert(data.error);
        }
    })
    .catch(err => console.error(err));
}
</script>

@endsection

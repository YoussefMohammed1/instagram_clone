@extends('mineLayout.template')

@section('title', 'Notifications')


@section('content')

    <h1>Notifications</h1>

    @if (!empty($data))
        <div class="mark_all_as_read">

            <a href="{{ route('notification.mark_all_as_read') }}" class="btn btn-success">Mark All As Read</a>

        </div>
    @endif


    <div class="notifications">

        @if (empty($data))

            <div class="alert alert-danger">No Notifications</div>
        @else
            @foreach ($data as $d)
                <div class="notification_box" data-post_id="{{ $d['post_id'] }}">
                    <a href="{{ route('profile.posts', $d['name']) }}#post-{{ $d['post_id'] }}">
                        <img src="{{ asset('users/' . $d['profile_img']) }}" alt="">
                        <span class="name">{{ $d['fullname'] }}</span> Mentioned You In This Post
                    </a>
                </div>
            @endforeach

        @endif

    </div>


    <script>
        let notifications_link = document.querySelectorAll(".notification_box");
        let markAsReadUrl = "{{ route('notification.read', ':id') }}"
        notifications_link.forEach((a) => {
            a.addEventListener("click", function() {
                let id = this.dataset.post_id;
                let url = markAsReadUrl.replace(":id", id)
                console.log(url)

                fetch(url, {
                    method: "GET",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    }
                })
            })
        })
    </script>

@endsection

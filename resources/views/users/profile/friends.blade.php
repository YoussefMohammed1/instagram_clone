@extends('mineLayout.template')

@section('title', 'Friends')


@section('content')

    <h1 class="friends_title">Friends</h1>

    <div class="friends">

        @if ($friends->isNotEmpty())
            @foreach ($friends as $friend)
                @php
                    $friendUser = $friend->sender_id == $user->id ? $friend->receiver : $friend->sender;
                @endphp

                <div class="friend">
                    <a href="{{ route('profile', $friendUser->name) }}" class="img">
                        <img src="{{ asset('users/' . $friendUser->userProfile->profile_img) }}" alt="">
                    </a>
                    <div class="name">
                        <a href="{{ route('profile', $friendUser->name) }}">
                            {{ $friendUser->fullname }}
                        </a>
                        <div class="friend_info">Friends</div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-danger w-100">There Is No Friends Exist</div>

        @endif



    </div>

@endsection

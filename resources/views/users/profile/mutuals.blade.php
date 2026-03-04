@extends('mineLayout.template')

@section('title', "Mutual Friends")

@section('content')

    <h1 class="friends_title">Mutual Friends</h1>

    <div class="friends">

        @if ($mutualFriends->isNotEmpty())
            @foreach ($mutualFriends as $friend)

                <div class="friend">
                    <a href="{{route('profile', $friend->name)}}" class="img">
                        <img src="{{asset("users/" . $friend->userProfile->profile_img)}}" alt="">
                    </a>
                    <div class="name">
                        <a href="{{route('profile', $friend->name)}}">{{$friend->fullname}}</a>
                        <div class="friend_info">Friends</div>
                    </div>
                </div>
            @endforeach

        @else

            <div class="alert alert-danger w-100">There Is No Mutuals Friends Exist</div>

        @endif



    </div>

@endsection

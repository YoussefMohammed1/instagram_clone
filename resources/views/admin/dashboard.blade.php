@extends('mineLayout.template')

@section('title', 'Admin Dashboard')

@section('content')

    <h1 class="main_title">Dashboard</h1>

    <div class="row dashboard">
        <div class="col-md-4">
            <div class="stat" style = "--color:#00bcd4">
                <i class="fa fa-users"></i>
                <div class = "info">
                    Members
                    <a href="{{route("admin.members.index")}}"><span>{{ \App\Models\User::where("role", "user")->count() }}</span></a>
                </div>

            </div>
        </div>


        <div class="col-md-4">
            <div class="stat" style = "--color:#f44336">
                <i class = "fa fa-tag"></i>
                <div class = "info">
                    Posts
                    <a href="{{route("admin.posts.index")}}"><span>{{ \App\Models\Post::count() }}</span></a>
                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="stat" style = "--color:#ff9800">
                <i class = "fa fa-comments"></i>
                <div class = "info">
                    Comments
                    <a href=""><span>{{ \App\Models\Comment::count() }}</span></a>
                </div>
            </div>
        </div>


    </div>

@endsection

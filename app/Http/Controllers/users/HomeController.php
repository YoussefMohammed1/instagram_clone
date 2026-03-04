<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Friend;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // return view("users.dashboard");
        $posts = Friend::where("sender_id", auth()->id())
            ->orWhere("receiver_id", auth()->id())
            ->with(["sender" => function ($q) {
                $q->where("name", "!=", auth()->user()->name);
            }, "receiver" => function ($q) {
                $q->where('name', '!=', auth()->user()->name);
            }])
            ->get();


        $friendsIds = Friend::where('sender_id', auth()->id())
            ->orWhere('receiver_id', auth()->id())
            ->get()
            ->map(function ($friend) {
                return $friend->sender_id == auth()->id()
                    ? $friend->receiver_id
                    : $friend->sender_id;
            });

        $posts = Post::whereIn("user_id", $friendsIds)
        ->with(["images", "user" ,"mentions.user"])->get();


        return view("users.dashboard", compact("posts"));
    }
}

<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function make_comment(Request $request, $id)
    {

        $comment = $request->input('comment');


        $comment = Comment::create([
            "post_id" => $id,
            "user_id" => auth()->id(),
            "comments" => $comment
        ]);

        return response()->json(["message", "success"]);
    }


    public function show_comment()
    {
        $comment = Comment::with("user", "user.userProfile")->get();
        return response()->json([
            "success" => true,
            "comments" => $comment,
        ]);
    }
}

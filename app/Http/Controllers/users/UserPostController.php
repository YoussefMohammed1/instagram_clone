<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Mention;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\SavedPost;
use App\Models\User;
use App\Notifications\TagsNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class UserPostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'post_image'   => 'required|array',                        // لازم يكون array
            'post_image.*' => 'file|mimes:jpg,jpeg,png,mp4',
            "description" => "string|nullable",
            't_name' => 'array|nullable',
            't_name.*' => 'string',
        ]);

        $post = Post::create([
            "user_id" =>  auth()->user()->id,
            'description' => $request->description,
        ]);

        if ($request->has('t_name') && is_array($request->t_name)) {
            foreach ($request->t_name as $name) {

                Mention::create([
                    "post_id" => $post->id,
                    "mentions" => $name
                ]);
            }
        }

        foreach ($request->file("post_image") as $image) {

            $imageName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
            $image->storeAs('posts', $imageName, 'public');

            PostImage::create([
                'post_id' => $post->id,
                'images'   => $imageName,
            ]);
        }

        if ($request->has('t_name') && is_array($request->t_name) && count($request->t_name) > 0) {
            $friends = User::whereIn("name", $request->t_name)->get();

            Notification::send($friends, new TagsNotification($post->id, auth()->id()));
        }



        return redirect()->route('dashboard')->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function pinned($id)
    {

        $post = Post::findorFail($id);
        if ($post->pinned == 0) {
            $post->update([
                "pinned" => 1
            ]);
        } else {

            $post->update([
                "pinned" => 0
            ]);
        }
        return response()->json([
            'success' => true,
            'pinned' => $post->pinned
        ]);
    }

    public function likes($id)
    {

        $like_exists = Like::where("user_id", auth()->id())->where("post_id", $id)->exists();

        if ($like_exists) {

            Like::where("user_id", auth()->id())->where("post_id", $id)->delete();

            return response()->json([
                "success" => true,
                "remove_like" => true
            ]);
        } else {

            Like::create([
                "user_id" => auth()->id(),
                "post_id" => $id
            ]);
            return response()->json([
                "success" => true,
                "put_like" => true
            ]);
        }
    }

    public function show_likes()
    {

        $like = Like::get();
        return response()->json([
            "success" => true,
            "likes" => $like
        ]);
    }

    public function saved($id)
    {
        $saved_exists = SavedPost::where("user_id", auth()->id())->where("post_id", $id)->exists();

        if ($saved_exists) {

            SavedPost::where("user_id", auth()->id())->where("post_id", $id)->delete();
            return response()->json([
                "success" => true,
                "unsaved_post" => true
            ]);
        } else {

            SavedPost::create([
                "user_id" => auth()->id(),
                "post_id" => $id
            ]);

            return response()->json([
                "success" => true,
                "saved_post" => true
            ]);
        }
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $post = Post::with("images")->find($id);
        if (!$post) {
            return response()->json(['error' => 'Post not found'], 404);
        }

        foreach ($post->images as $img) {
            $filePath = public_path('posts/' . $img->images);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $post->images()->delete();
        $post->delete();

        return response()->json(['success' => true]);
    }
}

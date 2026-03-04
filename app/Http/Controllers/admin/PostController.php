<?php

namespace App\Http\Controllers\admin;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PostImage;
use App\Models\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Post::with(['user', 'images'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'user');
            })
            ->get();
        return view("admin.posts.show_posts", compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::where("role", "user")->get();
        return view("admin.posts.add_posts", compact("users"));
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
            'post_image.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            "description" => "string|nullable",
            "member" => "required",
            "tags" => "string|nullable"
        ]);

        $post = Post::create([
            "user_id" =>  $request->member,
            'description' => $request->description,
            'tags' => $request->tags,
        ]);

        foreach ($request->file("post_image") as $image) {

            $imageName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
            $image->storeAs('posts', $imageName, 'public');

            PostImage::create([
                'post_id' => $post->id,
                'images'   => $imageName,
            ]);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = Post::with(['user:id,fullname', 'images'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'user');
            })->findorFail($id);

        $users = User::where("role", "user")->get();
        return view("admin.posts.edit_posts", compact("post", "users"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $post = Post::findorFail($id);

        $request->validate([
            'post_image'   => 'nullable|array',                        // لازم يكون array
            'post_image.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            "description" => "string|nullable",
            "post_owner" => "nullable",
            "tags" => "string|nullable"
        ]);

        if ($request->hasFile("post_image")) {

            PostImage::where('post_id', $post->id)->delete();

            foreach ($request->file('post_image') as $image) {

                $imageName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $image->storeAs('posts', $imageName, 'public');

                PostImage::create([
                    'post_id' => $post->id,
                    'images'  => $imageName
                ]);
            }

            return redirect()->route("admin.posts.edit", $post->id);
        } else {

            $post->update([
                "description" => $request->description,
                "tags" => $request->tags,
                "user_id" => $request->post_owner
            ]);

            return redirect()->route("admin.posts.edit", $post->id);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Post::findorFail($id)->delete();
        return redirect()->route("admin.posts.index");
    }
}

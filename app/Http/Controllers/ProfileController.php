<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Friend;
use App\Models\Mention;
use App\Models\Post;
use App\Models\SavedPost;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */


    public function index($name)
    {

        $user = User::where('name', $name)->firstOrFail();
        $posts = Post::with("images")->where("user_id", $user->id)->orderByDesc('pinned')->get();
        $saved_posts = SavedPost::with(["post", "post.images"])->where("user_id", auth()->id())->get();


        $friends = Friend::where(function ($q) use ($user) {
            $q->where(function ($q2) use ($user) {
                $q2->where("sender_id", auth()->id())
                    ->where("receiver_id", $user->id);
            })->orWhere(function ($q2) use ($user) {
                $q2->where("sender_id", $user->id)
                    ->where("receiver_id", auth()->id());
            });
        })
            ->where("status", "accepted")
            ->exists();

        // ------------------ Mutual Friends Count ------------------

        $myId = auth()->id();
        $otherId = $user->id;

        $myFriendsIds = Friend::where(function ($q) use ($myId) {
            $q->where('sender_id', $myId)
                ->orWhere('receiver_id', $myId);
        })
            ->where('status', 'accepted')
            ->get()
            ->map(fn($f) => $f->sender_id == $myId ? $f->receiver_id : $f->sender_id)
            ->toArray();

        $otherFriendsIds = Friend::where(function ($q) use ($otherId) {
            $q->where('sender_id', $otherId)
                ->orWhere('receiver_id', $otherId);
        })
            ->where('status', 'accepted')
            ->get()
            ->map(fn($f) => $f->sender_id == $otherId ? $f->receiver_id : $f->sender_id)
            ->toArray();

        $mutualFriendsCount = count(array_intersect($myFriendsIds, $otherFriendsIds)); // استخدم array_intersect
        // ----------------------------------------------------------


        return view("users.profile", compact('user', 'posts', 'friends', 'mutualFriendsCount', 'saved_posts'));
    }

    public function user_profile()
    {

        return view("users.profile");
    }

    public function posts($name)
    {
        $user  = User::with("userProfile")->where("name", $name)->firstOrFail();
        $posts = Post::with(["images", "mentions.user"])->where("user_id", $user->id)->orderByDesc('pinned')->get();


        return view("users.profile.posts", compact("user", "posts"));
    }

    public function saved_posts($name)
    {

        $posts = SavedPost::with(["post", "post.images", "post.user", "post.mentions.user"])->where("user_id", auth()->id())->get();
        return view("users.profile.saved", compact("posts"));
    }


    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function updateImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);


        $user = $request->user();

        if ($request->hasFile('image')) {

            // حذف الصورة القديمة لو موجودة
            if ($user->userProfile->profile_img) {
                $oldImage = public_path('users/' . $user->userProfile->profile_img);
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            // حفظ الصورة الجديدة
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('users'), $imageName);

            // حفظ في قاعدة البيانات
            $user->userProfile()->updateOrCreate(
                ['user_id' => $user->id],
                ['profile_img' => $imageName]
            );
        }

        return Redirect::route('profile.edit')->with('status', 'image-updated');
    }

    public function updateInfo(Request $request)
    {

        $request->validate([
            'bio'     => ['required', 'string'],
            'gender'  => ['required', 'in:male,female'],
            'mode'    => ['required', 'in:light,dark'],
            'privacy' => ['required', 'in:public,private'],
        ]);

        $user = auth()->user();
        $user->userProfile->where("user_id", $user->id)->update([
            "bio" => $request->bio,
            'gender'  => $request->gender,
            'mode'    => $request->mode,
            'privacy' => $request->privacy,
        ]);

        return Redirect::route('profile.edit');
    }
}

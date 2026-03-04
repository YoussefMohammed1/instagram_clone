<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Friend;
use App\Models\User;
use Illuminate\Http\Request;


class FriendController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($name)  //show Matuals Friends
    {
        $user = User::where("name", $name)->firstOrFail();

        if ($user->id == auth()->id()) {
            abort(403, 'You cannot view mutual friends with yourself.');
        }
        // المستخدم الحالي
        $myId = auth()->id();
        // المستخدم التاني
        $otherId = $user->id;

        // IDs أصدقاء المستخدم الحالي
        $myFriendsIds = Friend::where(function ($q) use ($myId) {
            $q->where('sender_id', $myId)
                ->orWhere('receiver_id', $myId);
        })
            ->where('status', 'accepted')
            ->get()
            ->map(function ($f) use ($myId) {
                return $f->sender_id == $myId ? $f->receiver_id : $f->sender_id;
            });


        // IDs أصدقاء المستخدم التاني
        $otherFriendsIds = Friend::where(function ($q) use ($otherId) {
            $q->where('sender_id', $otherId)
                ->orWhere('receiver_id', $otherId);
        })
            ->where('status', 'accepted')
            ->get()
            ->map(function ($f) use ($otherId) {
                return $f->sender_id == $otherId ? $f->receiver_id : $f->sender_id;
            });



        // أصدقاء مشتركين
        $mutualIds = $myFriendsIds->intersect($otherFriendsIds);

        // جلب بياناتهم
        $mutualFriends = User::with("userProfile")->whereIn('id', $mutualIds)->get();
        $mutualFriendsCount = $mutualFriends->count();

        return view("users.profile.mutuals", compact("mutualFriends", "mutualFriendsCount"));
    }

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
    public function store(Request $request, $id)
    {

        $action = $request->input('action');

        if ($action == "add") {

            $exists = Friend::where(function ($q) use ($id) {
                $q->where("sender_id", auth()->id())
                    ->where("receiver_id", $id);
            })->orWhere(function ($q) use ($id) {
                $q->where("sender_id", $id)
                    ->where("receiver_id", auth()->id());
            })->first();


            if ($exists) {
                return response()->json(['error' => 'Request already exists'], 400);
            }

            Friend::create([
                'sender_id' => auth()->id(),
                'receiver_id' => $id,
                'status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'status' => 'pending'
            ]);
        } elseif ($action == "cancel") {

            Friend::where(function ($q) use ($id) {
                $q->where("sender_id", auth()->id())
                    ->where("receiver_id", $id);
            })->orWhere(function ($q) use ($id) {
                $q->where("sender_id", $id)
                    ->where("receiver_id", auth()->id());
            })->delete();

            return response()->json(['success' => true]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Friend  $friend
     * @return \Illuminate\Http\Response
     */
    public function show($username)
    {
        $user = User::where("name", $username)->firstOrFail();
        $friends = Friend::with(["sender", "receiver"])->where(function ($q) use ($user) {
            $q->where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id);
        })
            ->where('status', 'accepted')
            ->get();

        return view("users.profile.friends", compact("user", "friends"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Friend  $friend
     * @return \Illuminate\Http\Response
     */
    public function edit(Friend $friend)
    {
        //
    }




    public function all_friends($id)
    {
        $friends = Friend::where(function ($q) use ($id) {
            $q->where("sender_id", $id)
                ->orWhere("receiver_id", $id);
        })
            ->with(['sender.userProfile', 'receiver.userProfile']) // جلب profile لكل sender و receiver
            ->get()
            ->map(function ($friend) use ($id) {
                // نرجع الـ friend الآخر
                $user = $friend->sender_id == $id ? $friend->receiver : $friend->sender;

                // نضيف بيانات الـ userProfile مباشرة
                $user->profile_img = $user->userProfile->profile_img ?? null;

                return $user;
            });

        return response()->json($friends);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Friend  $friend
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Friend $friend)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Friend  $friend
     * @return \Illuminate\Http\Response
     */
    public function destroy(Friend $friend)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Friend;
use App\Models\User;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function show($username)
    {
        $user = User::where("name", $username)->firstOrFail();
        $requests = Friend::with(["sender", "receiver"])->where(function ($q) use ($user) {
            $q->where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id);
        })->where("status", "pending")
            ->get();

        return view("users.profile.requests", compact("user", "requests"));
    }

    public function store(Request $request, $id) {
        $action = $request->input('action');
        if ($action == "confirm") {

            $friendRequest = Friend::where('sender_id', $id)
                ->where('receiver_id', auth()->id())
                ->where('status', 'pending')
                ->first();

            if (!$friendRequest) {
                return response()->json(['error' => 'Request not found'], 404);
            }

            $friendRequest->update([
                'status' => 'accepted'
            ]);

            return response()->json([
                'success' => true,
                'status' => 'accepted'
            ]);

        } elseif ($action == "cancel") {

            $deleted = Friend::where(function ($q) use ($id) {
                    $q->where('sender_id', auth()->id())
                    ->where('receiver_id', $id);
                })->orWhere(function ($q) use ($id) {
                    $q->where('sender_id', $id)
                    ->where('receiver_id', auth()->id());
                })->delete();

            if($deleted){
                return response()->json(['success' => true]);
            } else {
                return response()->json(['error' => 'Request not found'], 404);
            }
        }
    }
}

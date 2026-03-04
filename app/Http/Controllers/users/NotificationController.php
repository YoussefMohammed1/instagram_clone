<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function show()
    {
        $notifications = auth()->user()->unreadNotifications;

        $data = [];

        foreach ($notifications as $not) {

            $user = User::find($not->data["user_id"]);

            $data[] = [
                "name" => $user->name,
                "fullname" => $user->fullname,
                "profile_img" => $user->userProfile->profile_img,
                "post_id" => $not->data["post_id"],
                "notification_id" => $not->id,
            ];
        }

        return view("users.notifications", compact("data"));
    }


    public function fetch_notification($id)
    {

        $user = User::find($id);
        $data = [];

        foreach ($user->unreadNotifications as $not) {

            $user_id = User::find($not->data["user_id"]);

            $data[] = [
                "name" => $user_id->name,
                "fullname" => $user_id->fullname,
                "profile_img" => $user->userProfile->profile_img,
                "post_id" => $not->data["post_id"],
                "notification_id" => $not->id,
            ];
        }
        return response()->json($data);
    }


    public function read($id)
    {

        $getId = DB::table("notifications")->where("notifiable_id", auth()->user()->id)->where("data->post_id", $id)->pluck("id");
        DB::table("notifications")->where("id", $getId)->update(["read_at" => now()]);

        return response()->json(["message" => "success"]);
    }

    public function mark_all_as_read() {
        foreach(auth()->user()->unreadNotifications as $notification) {
            $notification->markAsRead();
        }
        return redirect()->route("notification.show");
    }
}

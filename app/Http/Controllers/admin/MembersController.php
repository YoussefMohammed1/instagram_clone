<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::with("userProfile")->where("role", "user")->get();
        return view("admin.members.show_members", compact("users"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("admin.members.add_members");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if ($request->hasFile("profile_img")) {

            $image = $request->file('profile_img');
            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->storeAs("users", $imageName, "public");
        } else {

            $imageName = "default.jpg";
        }

        $user = User::create([
            "name" => $request->username,
            "password" => Hash::make($request->password),
            "email" => $request->email,
            "fullname" => $request->fullname,
            "role" => $request->role,

        ]);

        UserProfile::create([
            "user_id" => $user->id,
            "profile_img" => $imageName
        ]);

        return redirect()->route("admin.members.index");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::with("userProfile")->findorFail($id);
        return view("admin.members.edit_members", compact("user"));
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

        $user = User::findorFail($id);

        if ($request->hasFile("profile_img")) {

            $image = $request->file('profile_img');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->storeAs("users", $imageName, "public");

            UserProfile::where('user_id', $user->id)->update([
                "profile_img" => $imageName
            ]);

            return redirect()->route("admin.members.edit", $user->id);
        } else {

            $password = "";

            if(empty($request->new_password)) {

                $password = $request->old_password;

            } else {

                $password = $request->new_password;

            }

            $user->update([

                "name" => $request->username,
                "email" => $request->email,
                "fullname" => $request->fullname,
                "role" => $request->role,
                "password" => $password

            ]);

            return redirect()->route("admin.members.edit", $user->id);


        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::findorFail($id)->delete();
        return redirect()->route("admin.members.index");
    }
}

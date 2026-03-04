@extends('mineLayout.template')

@section('title', 'Edit Member')

@section('content')

    <h1 class="mt-3 mb-5 page_title">Edit Member <span>{{ $user->fullname }}</span> </h1>

     <div class="row edit_member">
        <div class="col-md-12">

            <div class="container text-center mb-3 info-btn">
                <button class="btn btn-primary edit-profile-img" data-info = "img">Edit Image</button>
                <button class="btn btn-secondary edit-profile-information" data-info = "information">Edit Information</button>
            </div>

            <div class = 'text-center edit-img mb-5'>
                <img src = "{{asset('users/' . $user->userProfile->profile_img)}}" alt="">
            </div>"


            <form action ="{{route("admin.members.update", $user->id)}}" method = "POST" class="information">
                @csrf
                @method('PUT')

                <!-- Start Username Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Username</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "username"  value = "{{$user->name}}" autocomplete = "off" required>
                    </div>
                </div>
                <!-- End Username Fields -->

                <!-- Start Password Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Password</label>
                    <div class="col-sm-8 position-relative">
                        <input type="hidden" class="input-password form-control" name = "old_password" value = "{{$user->password}}" autocomplete = "new-password">
                        <input type="password" class="input-password form-control" name = "new_password" placeholder="Your Password Not Required" autocomplete = "new-password">
                    </div>
                </div>
                <!-- End Password Fields -->

                <!-- Start Email Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" name = "email" value = "{{$user->email}}" required>
                    </div>
                </div>
                <!-- End Email Fields -->

                <!-- Start Fullname Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Fullname</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "fullname" value = "{{$user->fullname}}" required>
                    </div>
                </div>
                <!-- End Fullname Fields -->

                <!-- Start Role Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Role</label>
                    <div class="col-sm-8">
                        <select name="role" required class="form-control">
                            <option value="user" @if ($user->role == "user") selected @endif>User</option>
                            <option value="admin"  @if ($user->role == "admin") selected @endif>Admin</option>
                        </select>
                    </div>
                </div>
                <!-- End Role Fields -->

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" class="btn btn-primary mb-5" value = "Edit Member">
                    </div>
                </div>

            </form>



            <!-- Edit Image Form -->
            <form action="{{route("admin.members.update", $user->id)}}" method="POST" class ="img" enctype = "multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Start Avatar Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">User Avatar</label>
                    <div class="col-sm-8">
                        <input type="file" class="form-control" name = "profile_img" value="{{$user->userProfile->profile_img}}">
                    </div>
                </div>
                <!-- End Avatar Fields -->

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" name = "img" class="btn btn-primary" value= "Edit Image">
                    </div>
                </div>

            </form>
            <!-- Edit Image Form -->

        </div>

    </div>


@endsection

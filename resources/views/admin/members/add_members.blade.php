@extends('mineLayout.template')

@section('title', 'Add New Members')

@section('content')

    <h1 class="mt-3 mb-5">Add Members</h1>

     <div class="row add_member">
        <div class="col-md-12">
            <form action ="{{route("admin.members.store")}}" method = "POST" enctype = "multipart/form-data">
                @csrf
                <!-- Start Username Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Username</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "username"  placeholder="Username To Login" autocomplete = "off" required>
                    </div>
                </div>
                <!-- End Username Fields -->

                <!-- Start Password Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Password</label>
                    <div class="col-sm-8 position-relative">
                        <input type="password" class="input-password form-control" name = "password" placeholder="Your Password Must Be Strong" autocomplete = "new-password" required>
                        <i class="fa fa-eye show-pass"></i>
                    </div>
                </div>
                <!-- End Password Fields -->

                <!-- Start Email Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" name = "email" placeholder="Your Email Must Be Valid" required>
                    </div>
                </div>
                <!-- End Email Fields -->

                <!-- Start Fullname Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Fullname</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "fullname" placeholder="This is Your Profile Name" required>
                    </div>
                </div>
                <!-- End Fullname Fields -->

                <!-- Start Avatar Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">User Avatar</label>
                    <div class="col-sm-8">
                        <input type="file" class="form-control" name = "profile_img">
                    </div>
                </div>
                <!-- End Avatar Fields -->

                <!-- Start Role Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Role</label>
                    <div class="col-sm-8">
                        <select name="role" required class="form-control">
                            <option value="">choose role of user</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>

                        </select>
                    </div>
                </div>
                <!-- End Role Fields -->

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" class="btn btn-primary" value = "Add Member">
                    </div>
                </div>

            </form>
        </div>

    </div>


@endsection

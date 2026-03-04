@extends('mineLayout.template')

@section('title', 'Add New Posts')

@section('content')

    <h1 class="mt-3 mb-5">Add Post</h1>

     <div class="row add_member">
        <div class="col-md-12">
            <form action ="{{route("admin.posts.store")}}" method = "POST" enctype = "multipart/form-data">
                @csrf

                <!-- Start Post Image Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Post Image</label>
                    <div class="col-sm-8">
                        <input type="file" class="form-control" name = "post_image[]" multiple required>
                    </div>
                </div>
                <!-- End Post Image Fields -->

                <!-- Start Description Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "description"  placeholder="Description Of Post">
                    </div>
                </div>
                <!-- End Description Fields -->

                <!-- Start Member Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Member</label>
                    <div class="col-sm-8 position-relative">
                        <select name="member" class="form-control" required>
                            <option value="">Choose Member</option>
                            @foreach ($users as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- End Member Fields -->

                <!-- Start Tags Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Tags</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" name = "tags" placeholder="(Optional) Separate Between Tags Using ( , ) ">
                    </div>
                </div>
                <!-- End Tags Fields -->

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" class="btn btn-primary" value = "Add Post">
                    </div>
                </div>

            </form>
        </div>

    </div>


@endsection

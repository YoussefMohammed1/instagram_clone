@extends('mineLayout.template')

@section('title', 'Add New Comments')

@section('content')

    <h1 class="mt-3 mb-5">Add Comments</h1>

     <div class="row add_comments">
        <div class="col-md-12">
            <form action ="{{route("admin.comments.store")}}" method = "POST">
                @csrf

                <!-- Start Post Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Role</label>
                    <div class="col-sm-8">
                        <select name="post_id" required class="form-control">
                            <option value="">choose post</option>
                            @foreach ($posts as $post)

                                <option value="{{$post->id}}">{{$post->id}}</option>

                            @endforeach

                        </select>
                    </div>
                </div>
                <!-- End Post Fields -->

                <!-- Start Comment Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Comment</label>
                    <div class="col-sm-8">
                        <textarea name="comment" class="form-control"></textarea>
                    </div>
                </div>
                <!-- End Comment Fields -->

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" class="btn btn-primary" value = "Add Comment">
                    </div>
                </div>

            </form>
        </div>

    </div>


@endsection

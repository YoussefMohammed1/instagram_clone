@extends('mineLayout.template')

@section('title', 'Edit Member')

@section('content')

    <h1 class="mt-3 mb-5 page_title">Edit Comment</h1>

     <div class="row edit_comment">
        <div class="col-md-12">

            <form action ="{{route("admin.comments.update", $comment->id)}}" method = "POST" class="information">
                @csrf
                @method('PUT')


                <!-- Start Post Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Post</label>
                    <div class="col-sm-8">
                        <select name="post_id" class="form-control">
                            @foreach ($posts as $post)
                                <option @if($post->id == $comment->post_id) selected @endif value="{{$post->id}}">{{$post->id}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- End Post Fields -->

                <!-- Start Comment Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Comment</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "comment"  value = "{{$comment->comments}}" required>
                    </div>
                </div>
                <!-- End Comment Fields -->


                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" class="btn btn-primary mb-5" value = "Edit Member">
                    </div>
                </div>

            </form>


        </div>

    </div>


@endsection

@extends('mineLayout.template')

@section('title', 'Edit Member')

@section('content')

    <h1 class="mt-3 mb-5 page_title">Edit Post</h1>

    <div class="row edit_post">
        <div class="col-md-12">

            @if ($post->images->count() > 1)


                <div id="carouselPost{{ $post->id }}" class="carousel slide" data-bs-ride="carousel">
                    <div class="header">
                        <img src="{{asset("users/" . $post->user->userProfile->profile_img)}}" alt="">
                        <span class="name">{{ $post->user->fullname }}</span>
                    </div>

                    <div class="carousel-inner">
                        @foreach($post->images as $key => $img)
                            <div class="carousel-item @if($key == 0) active @endif">
                                <img src="{{ asset('posts/' . $img->images) }}" class="post_imgs" alt="">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselPost{{ $post->id }}" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselPost{{ $post->id }}" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                    <div class="footer">
                        <span class="name">{{ $post->user->fullname }}</span>
                        <div class="tags">Tags:
                            @if ($post->tags == NULL)
                                No Tags Exist
                            @else
                                $post->tags
                            @endif
                        </div>
                    </div>
                </div>
            @elseif ($post->images->count() == 1)
            <div class="carousel">
                <div class="header">
                    <img src="{{asset("users/" . $post->user->userProfile->profile_img)}}" alt="">
                    <span class="name">{{ $post->user->fullname }}</span>
                </div>
                <img src="{{ asset('posts/' . $post->images->first()->images) }}" class="post_imgs" alt="">
                <div class="footer">
                    <span class="name">{{ $post->user->fullname }}</span>
                    <div class="tags">Tags:
                        @if ($post->tags == NULL)
                            No Tags Exist
                        @else
                            $post->tags
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="container text-center mb-3 mt-3 info-btn">
                <button class="btn btn-primary edit-profile-img" data-info = "img">Edit Image</button>
                <button class="btn btn-secondary edit-profile-information" data-info = "information">Edit Information</button>
            </div>


            <form action ="{{route("admin.posts.update", $post->id)}}" method = "POST" class="information">
                @csrf
                @method('PUT')

                <!-- Start Post Owner Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Post Owner</label>
                    <div class="col-sm-8">
                        <select name="post_owner" class="form-control">
                            @foreach ($users as $user)

                                <option value="{{$user->id}}"
                                    {{ $post->user_id == $user->id ? 'selected' : '' }}>
                                    {{$user->name}}
                                </option>

                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- End Post Owner Fields -->

                <!-- Start Description Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-8 position-relative">
                        <input type="text" class="form-control" name = "description" value = "{{$post->description}}">
                    </div>
                </div>
                <!-- End Description Fields -->

                <!-- Start Tags Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Tags</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name = "tags" value = "{{$post->tags}}">
                    </div>
                </div>
                <!-- End Tags Fields -->


                <div class="form-group row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-8">
                        <input type="submit" class="btn btn-primary mb-5" value = "Edit Post">
                    </div>
                </div>

            </form>



            <!-- Edit Image Form -->
            <form action="{{route("admin.posts.update", $post->id)}}" method="POST" class ="img" enctype = "multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Start Avatar Fields -->
                <div class="form-group row mb-2">
                    <label class="col-sm-2 col-form-label">Post Image</label>
                    <div class="col-sm-8">
                        <input type="file" class="form-control" name = "post_image[]" multiple>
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

@extends('mineLayout.template')

@section('title', 'Posts')

@section('content')

    <h1 class="mt-3 mb-5 page_title">Posts</h1>

     <div class="row posts">

        <div class="show_posts">
            <a href="{{route("admin.posts.create")}}" class="btn btn-primary mb-3">Add New Post</a>
        </div>

        @if (\App\Models\Post::count() != 0)
            <div class="col-md-12">
                <div class="table-responsive">

                    <table class="table">
                    <thead class="table-dark">

                        <tr>
                                <th scope="col">#</th>
                                <th scope="col">Post_Img</th>
                                <th scope="col">username</th>
                                <th scope="col">Description</th>
                                <th scope="col">Date_Create</th>
                                <th scope="col">Control</th>

                        </tr>
                    </thead>
                    <tbody>

                            @php
                                $i = 0;
                            @endphp
                            @foreach ($posts as $post)
                                <tr>
                                    <th>{{++$i}}</th>
                                <td>
                                    @if ($post->images->count() > 1)
                                        <div id="carouselPost{{ $post->id }}" class="carousel slide" data-bs-ride="carousel">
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
                                        </div>
                                    @elseif ($post->images->count() == 1)
                                        <img src="{{ asset('posts/' . $post->images->first()->images) }}" class="post_imgs" alt="">
                                    @endif

                                </td>
                                    <td>{{$post->user->name}} => {{$post->user->fullname}}</td>
                                    <td>{{$post->description}}</td>
                                    <td>{{$post->created_at}}</td>
                                    <td>
                                        <a class="btn btn-success" href="{{route("admin.posts.edit", $post->id)}}">Edit</a>

                                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>

                                    </td>
                            </tr>
                            @endforeach




                    </tbody>
                </table>

                </div>
            </div>
        @else

            <span class="alert alert-danger">No Posts To Show</span>

        @endif



    </div>


@endsection

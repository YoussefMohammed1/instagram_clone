@extends('mineLayout.template')

@section('title', 'Comments')

@section('content')

    <h1 class="mt-3 mb-5 page_title">Comments</h1>

     <div class="row comments">

        <div class="add_member">
            <a href="{{route("admin.comments.create")}}" class="btn btn-primary mb-3">Add New Comment</a>
        </div>


        @if (\App\Models\Comment::count() != 0)
            <div class="col-md-12">

                <div class="table-responsive">

                        <table class="table">
                        <thead class="table-dark">

                            <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Username</th>
                                    <th scope="col">Comment</th>
                                    <th scope="col">AddedDate</th>
                                    <th scope="col">Control</th>

                            </tr>
                        </thead>
                        <tbody>
                                @php
                                    $i = 0;
                                @endphp
                                @foreach ($comments as $comment)
                                    <tr>
                                        <th>{{++$i}}</th>
                                        <td>{{$comment->post->user->fullname}}</td>
                                        <td>{{$comment->comments}}</td>
                                        <td>{{$comment->created_at}}</td>
                                        <td>
                                            <a class="btn btn-success" href="{{route("admin.comments.edit", $comment->id)}}">Edit</a>

                                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" style="display:inline-block;">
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

            <span class="alert alert-danger">No Comments To Show</span>

        @endif



    </div>


@endsection

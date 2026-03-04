@extends('mineLayout.template')

@section('title', 'Members')

@section('content')

    <h1 class="mt-3 mb-5 page_title">Members</h1>

     <div class="row members">

        <div class="add_member">
            <a href="{{route("admin.members.create")}}" class="btn btn-primary mb-3">Add New Member</a>
        </div>

        @if (\App\Models\User::count() != 0)
            <div class="col-md-12">
                <div class="table-responsive">

                    <table class="table">
                    <thead class="table-dark">

                        <tr>
                                <th scope="col">#</th>
                                <th scope="col">User_Img</th>
                                <th scope="col">Username</th>
                                <th scope="col">Email</th>
                                <th scope="col">Fullname</th>
                                <th scope="col">Register_Date</th>
                                <th scope="col">Control</th>

                        </tr>
                    </thead>
                    <tbody>
                            @php
                                $i = 0;
                            @endphp
                            @foreach ($users as $user)
                                <tr>
                                    <th>{{++$i}}</th>
                                    <td>
                                        <img src="{{ asset('users/' . $user->userProfile->profile_img) }}" alt="">
                                    </td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->fullname}}</td>
                                    <td>{{$user->created_at}}</td>
                                    <td>
                                        <a class="btn btn-success" href="{{route("admin.members.edit", $user->id)}}">Edit</a>

                                        <form action="{{ route('admin.members.destroy', $user->id) }}" method="POST" style="display:inline-block;">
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

            <span class="alert alert-danger">No Users To Show</span>

        @endif


    </div>


@endsection

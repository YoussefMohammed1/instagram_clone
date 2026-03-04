@extends('mineLayout.template')

@section('title', "Profile")


@section('content')


<div class="profile">
  {{-- Start Include Profile Header --}}
  @include('users.profile.profile_header')
  {{-- End Include Profile Header --}}


    {{-- Start Include Profile Header --}}
    @include('users.profile.profile_post_type')
    {{-- End Include Profile Header --}}

</div>



@endsection

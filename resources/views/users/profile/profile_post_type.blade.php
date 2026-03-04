<div class="post-type">
    <div class = 'active' data-type = 'profile-posts'>Posts</div>
    @if (auth()->check() && auth()->user()->name == $user->name)
        <div data-type = 'profile-saved'>Saved</div>
    @endif
</div>


<div class="cont">
    <div class="profile-posts active">



        @if (!$friends && $user->userProfile->privacy == 'private' && auth()->user()->name != $user->name)

            <span class="alert alert-danger">This Account Is Private</span>
        @else
            @if ($posts->count() != 0)

                @foreach ($posts as $post)
                    <a href="{{ route('profile.posts', $user->name) }}#post-{{ $post->id }}" class="img"
                        style="position: relative;">

                        @if (isset($post->images[0]) && pathinfo($post->images[0]->images, PATHINFO_EXTENSION) != 'mp4')
                            <img src="{{ asset('posts/' . $post->images[0]->images) }}" alt="">
                        @else
                            <video src="{{ asset('posts/' . $post->images[0]->images) }}"></video>
                        @endif

                        <span style="position: absolute; right: 13px; color: white;">
                            @if ($post->pinned != 0)
                                <i class="fa fa-thumbtack" style="transform: rotate(45deg)"></i>
                            @endif
                        </span>
                    </a>
                @endforeach
            @else
                <span class="alert alert-danger">There Is No Post Yet</span>


            @endif


        @endif




    </div>

    @if (auth()->check() && auth()->user()->name == $user->name)

    <div class="profile-saved">

        @if ($saved_posts->count() != 0)

            @foreach ($saved_posts as $post)
                <a href="{{ route('profile.saved', $user->name) }}#post-{{ $post->post_id }}" class="img"
                    style="position: relative;">

                    @if (isset($post->post->images[0]) && pathinfo($post->post->images[0]->images, PATHINFO_EXTENSION) != 'mp4')
                        <img src="{{ asset('posts/' . $post->post->images[0]->images) }}" alt="">
                    @else
                        <video src="{{ asset('posts/' . $post->post->images[0]->images) }}"></video>
                    @endif

                </a>

            @endforeach
        @else
            <span class="alert alert-danger">There Is No Saved Posts To Show</span>


        @endif

    </div>

    @endif

</div>

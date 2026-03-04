<aside class="sidebar">
    <header class="sidebar-header">
        <img
            class="logo-img"
            src="https://raw.githubusercontent.com/zouraiz523/Instagram-Sidebar-/b2750eba8fa31cde49364428bf28fbb41b3a02f0/Instagram%20Sidebar%20Coding/logo.svg"
        />
        <i class="logo-icon uil uil-instagram"></i>
    </header>
    <nav>
        <button>
            <span class="{{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}">

                <a href="{{route("admin.dashboard")}}"><i class="uil uil-estate"></i></a>
                <span><a href="{{route("admin.dashboard")}}">Home</a></span>

            </span>
        </button>

        {{-- <button>
            <span class="{{ Route::currentRouteName() == 'test' ? 'active' : '' }}">
                <i class="uil uil-search"></i>
                <span>Search</span>
            </span>
        </button> --}}

        <button>
            <span class="{{ Route::currentRouteName() == 'admin.members.index' ? 'active' : '' }}">

                <a href="{{route("admin.members.index")}}"><i class="fa fa-users"></i></a>
                <span><a href="{{route("admin.members.index")}}">Members</a></span>
            </span>
        </button>

        <button>
            <span class="{{ Route::currentRouteName() == 'admin.posts.index' ? 'active' : '' }}">

                <a href="{{route("admin.posts.index")}}"><i class="fa fa-square-plus"></i></a>
                <span><a href="{{route("admin.posts.index")}}">Posts</a></span>
            </span>
        </button>

        <button>
            <span class="{{ Route::currentRouteName() == 'admin.comments.index' ? 'active' : '' }}">

                <a href="{{route("admin.comments.index")}}"><i class="fa fa-comments"></i></a>
                <span><a href="{{route("admin.comments.index")}}">Comments</a></span>
            </span>
        </button>

        <button>
            <span>

                <img src="{{asset("users/" . auth()->user()->userProfile->profile_img)}}" data-bs-toggle="dropdown">

                <span type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" class="w-100 text-start">
                    {{ Auth::user()->name }}
                </span>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="padding: 10px;">
                    <li><a class="dropdown-item" href="{{route('profile.edit')}}">Profile</a></li>
                    <form method="POST" action="{{ route('logout') }}">
                    @csrf

                        <li><a class="dropdown-item" href="{{route('logout')}}" onclick="event.preventDefault();
                                                this.closest('form').submit();">Logout</a></li>

                    </form>
                </ul>
            </span>
        </button>


    </nav>
</aside>

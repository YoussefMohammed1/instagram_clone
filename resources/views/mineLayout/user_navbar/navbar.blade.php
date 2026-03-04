<aside class="sidebar">
    <header class="sidebar-header">
        <img class="logo-img"
            src="https://raw.githubusercontent.com/zouraiz523/Instagram-Sidebar-/b2750eba8fa31cde49364428bf28fbb41b3a02f0/Instagram%20Sidebar%20Coding/logo.svg" />
        <i class="logo-icon uil uil-instagram"></i>
    </header>
    <nav>
        <button>
            <span class="{{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">

                <a href="{{url("dashboard")}}"><i class="uil uil-estate"></i></a>
                <span><a href="{{url("dashboard")}}">Home</a></span>

            </span>
        </button>

        <button>
            <span class="search">
                <i class="uil uil-search"></i>
                <span>Search</span>
            </span>

            @include('users.search_users')
        </button>

        <button>
            <span>

                <a href="{{route("chat")}}"><i class="uil uil-location-arrow"></i></a>
                <span><a href="{{route("chat")}}">Messages</a></span>
            </span>
        </button>

        <button>
            <span>

                <a href="{{ route('notification.show') }}">
                    <i class="uil uil-heart">
                        <span class="notification_count" style="display: none"></span>
                    </i>
                </a>
                <span><a href="{{ route('notification.show') }}">Notifications</a></span>
            </span>
        </button>

        <button>
            <span class="create">

                <a href=""><i class="uil uil-plus-circle"></i></a>
                <span>Create</span>
            </span>
        </button>

        @include('users.create_posts')

        <button>
            <span>

                <img src="{{ asset('users/' . auth()->user()->userProfile->profile_img) }}" data-bs-toggle="dropdown">

                <span type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false"
                    class="w-100 text-start">
                    {{ Auth::user()->name }}
                </span>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="padding: 10px;">
                    <li><a class="dropdown-item" href="{{ route('profile', auth()->user()->name) }}">Profile</a></li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <li><a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">Logout</a>
                        </li>

                    </form>
                </ul>
            </span>
        </button>


    </nav>
</aside>

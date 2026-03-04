@extends('mineLayout.template')

@section('title', 'Posts')


@section('content')

    <h1>Posts</h1>
    <div class="posts">


        @foreach ($posts as $post)
            <div class="post_box" data-post_id="{{ $post->id }}" id="post-{{ $post->id }}">


                <div class="post_info">
                    <a href="{{ route('profile', $user->name) }}">

                        <img src="{{ asset('users/' . $user->userProfile->profile_img) }}" alt="">
                        <span class="fullname">{{ $user->fullname }}</span>

                    </a>

                    <span class="options">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span style="font-weight:bold; font-size: 22px;"><i
                                        class="fa fa-ellipsis-vertical"></i></span>
                            </a>

                            <ul class="dropdown-menu">
                                <li style="padding:5px 10px; cursor: pointer; font-weight: bold;" class="copy-link">
                                    <i class="fa fa-paperclip"></i> Copy Link
                                    <span class="copy-text" style="display: none">
                                        {{ route('profile.posts', ['name' => $user->name, 'id' => $post->id]) }}
                                    </span>
                                </li>

                                <li style="padding:5px 10px; cursor: pointer; font-weight: bold;" class="pinned"
                                    data-post_id="{{ $post->id }}">
                                    <i class="fa fa-thumbtack"></i>
                                    @if ($post->pinned == 0)
                                        <span class="pin">Pinned</span>
                                    @else
                                        <span>Remove Pinned</span>
                                    @endif
                                </li>
                                <li class="delete" data-id="{{ $post->id }}"
                                    style="padding:5px 10px; cursor: pointer; font-weight: bold;">
                                    <i class="fa fa-trash" style="color: red"></i> <span style="color: red">Delete</span>
                                </li>

                            </ul>
                        </li>
                    </span>

                </div>

                <div class="post_img">
                    @if ($post->images->isNotEmpty())
                        @if ($post->images->count() == 1)
                            @if (pathinfo($post->images[0]->images, PATHINFO_EXTENSION) != 'mp4')
                                <img src="{{ asset('posts/' . $post->images[0]->images) }}" alt="">
                            @else
                                <video controls src="{{ asset('posts/' . $post->images[0]->images) }}"></video>
                            @endif
                        @elseif($post->images->count() > 1)
                            <div id="carouselPost{{ $post->id }}" class="carousel slide" style="width: 100%"
                                data-bs-ride="carousel">


                                <div class="carousel-inner">

                                    @foreach ($post->images as $key => $img)
                                        @if (pathinfo($img->images, PATHINFO_EXTENSION) == 'mp4')
                                            <div class="carousel-item @if ($key == 0) active @endif">
                                                <video controls src="{{ asset('posts/' . $img->images) }}"></video>

                                            </div>
                                        @else
                                            <div class="carousel-item @if ($key == 0) active @endif">
                                                <img src="{{ asset('posts/' . $img->images) }}" class="post_imgs"
                                                    alt="">
                                            </div>
                                        @endif
                                    @endforeach

                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselPost{{ $post->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselPost{{ $post->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>

                            </div>
                        @endif
                    @endif


                </div>

                <div class="post_actions">
                    <div class="left">

                        @if (\App\Models\Like::where('user_id', auth()->id())->where('post_id', $post->id)->exists())
                            <i class="red fa fa-heart like" data-post_id="{{ $post->id }}"></i>
                        @else
                            <i class="fa fa-heart like" data-post_id="{{ $post->id }}"></i>
                        @endif

                        <i class="fa fa-comment comment" data-bs-toggle="modal"
                            data-bs-target="#modal-{{ $post->id }}"></i>
                    </div>

                    <div class="right">
                        @if (\App\Models\SavedPost::where('user_id', auth()->id())->where('post_id', $post->id)->exists())
                            <i class="red fa fa-bookmark save" data-post_id="{{ $post->id }}"></i>
                        @else
                            <i class="fa fa-bookmark save" data-post_id="{{ $post->id }}"></i>
                        @endif
                    </div>
                </div>

                <span class="num_of_likes">
                    <span></span> Likes
                </span>

                <span class="num_of_comments fw-bold">
                    <span></span> Comments
                </span>

                <div class="caption">

                    <div class="name">
                        <span class="fullname">{{ $user->fullname }}</span>
                        <span class="description">{{ $post->description }}</span>
                    </div>

                    <div class="tags">
                        @foreach ($post->mentions as $mention)
                            <a href="{{ route('profile', $mention->user->name) }}">
                                @ {{ $mention->user->fullname }}
                            </a>
                        @endforeach
                    </div>

                </div>

                <div class="comments">

                    <input type="text" class="form-control" placeholder="Write A Comment">
                    <span class="add_comment" data-post_id= "{{ $post->id }}">Post</span>

                </div>

                <div class="modal fade comment_box" data-post_id="{{ $post->id }}" id="modal-{{ $post->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">New message</h5>
                                <span type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></span>
                            </div>
                            <div class="modal-body">
                                <!-- comments go here -->
                            </div>
                            <div class="modal-footer">
                                <div class="comments" style="width:100%;">

                                    <input type="text" class="form-control" placeholder="Write A Comment">
                                    <span class="add_comment" data-post_id= "{{ $post->id }}">Post</span>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        @endforeach


    </div>


    <!-- Start Script For Copy Link -->
    <script>
        let copyLink = document.querySelectorAll(".copy-link");


        copyLink.forEach((link) => {
            link.addEventListener("click", () => {

                let input = document.createElement("input");
                input.value = link.lastElementChild.textContent;
                document.body.appendChild(input);
                input.select();
                document.execCommand("copy");
                document.body.removeChild(input);

                let copied = document.createElement("span");
                copied.classList.add("copied");
                copied.append(document.createTextNode("Copied"));

                link.parentElement.parentElement.parentElement.parentElement.parentElement.appendChild(
                    copied);
                setTimeout(() => {
                    copied.remove();
                }, 1500);

            })
        })
    </script>
    <!-- End Script For Copy Link -->

    <!-- Start Script For Pinned Post -->
    <script>
        let pinned = document.querySelectorAll(".pinned");
        let pinnedUrl = "{{ route('posts.pinned', ':id') }}";

        pinned.forEach((pinned) => {
            pinned.addEventListener("click", function() {


                make_post_pinned(pinned.dataset.post_id);

                if (pinned.firstElementChild.nextElementSibling.classList.contains("pin")) {
                    pinned.firstElementChild.nextElementSibling.innerHTML = "Remove Pinned";
                    pinned.firstElementChild.nextElementSibling.classList.remove("pin")
                } else {
                    pinned.firstElementChild.nextElementSibling.innerHTML = "Pinned";
                    pinned.firstElementChild.nextElementSibling.classList.add("pin")
                }
            })
        })

        function make_post_pinned(id) {
            let url = pinnedUrl.replace(':id', id);

            fetch(url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },

                }).then(res => res.json())
                .then(data => {
                    if (data.success) {

                        console.log(data)
                    }


                })
                .catch(err => console.error(err));
        }
    </script>
    <!-- End Script For Pinned Post -->

    <!-- Start Script For Add Like-->
    <script>
        let likes = document.querySelectorAll(".left .like");
        let likeUrl = "{{ route('posts.like', ':id') }}";


        likes.forEach((like) => {
            like.addEventListener("click", function() {


                like.classList.toggle("red");
                like.classList.toggle("animate-up");
                like.classList.toggle("animate-down");

                make_like(like.dataset.post_id)
                    .then(() => {
                        show_like(like.dataset.post_id);
                    });


            })
        })

        function make_like(id) {
            let like_url = likeUrl.replace(':id', id);

            return fetch(like_url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },

                }).then(res => res.json())
                .catch(err => console.error(err));
        }


        let show_like_url = "{{ route('posts.show_like') }}";

        function show_like(id) {

            fetch(show_like_url, {
                    method: "GET",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },

                }).then(res => res.json())
                .then(data => {
                    if (data.success) {

                        let count = data.likes.filter(like => like.post_id == id).length;
                        let el = document.querySelector(`.like[data-post_id='${id}']`);
                        if (el) {
                            el.parentElement.parentElement.nextElementSibling.innerHTML = count + " Likes";
                        }

                    }


                })
                .catch(err => console.error(err));
        }


        let posts = document.querySelectorAll(".post_box")

        posts.forEach((post) => {
            show_like(post.dataset.post_id)
        })
    </script>
    <!-- End Script For Add Like -->


    <!-- Start Script For Add Comment In Post -->
    <script>
        let comments = document.querySelectorAll(".comments input");
        let add_comment_btn = document.querySelectorAll(".comments span.add_comment");
        let comment_url = "{{ route('comment.make', ':id') }}";
        let show_comment_url = "{{ route('comment.show') }}";
        let profile_link = "{{ route('profile.posts', ':name') }}";
        let user_comment_profile_img = "{{ asset('users/id') }}";
        let the_profile = "{{ route('profile', ':name') }}"



        comments.forEach((comment) => {
            comment.addEventListener("input", function() {
                if (comment.value != "") {
                    comment.nextElementSibling.style.display = "block";
                } else {
                    comment.nextElementSibling.style.display = "none";

                }

            })
        })

        add_comment_btn.forEach((add) => {
            add.addEventListener("click", function() {

                make_comment(add.dataset.post_id, add.previousElementSibling.value)
                    .then(() => {
                        add.previousElementSibling.value = "";
                        add.style.display = "none"
                        show_comment(add.dataset.post_id);
                    });
            })
        })


        function make_comment(id, comment) {

            let make_comment_url = comment_url.replace(':id', id);

            return fetch(make_comment_url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        comment: comment
                    })


                }).then(res => res.json())
                .then(data => {
                    if (data.success) {

                        console.log(data)
                    }


                })
                .catch(err => console.error(err));
        }


        function show_comment(id) {

            fetch(show_comment_url, {
                    method: "GET",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },

                }).then(res => res.json())
                .then(data => {
                    if (data.success) {


                        let comment_count = data.comments.filter(comment => comment.post_id == id).length;
                        let comment = data.comments.filter(comment => comment.post_id == id);
                        let com = document.querySelector(`.comment_box[data-post_id='${id}']`);
                        let comment_container = com.querySelector(".modal-body");

                        if (com) {
                            if (comment_count > 0) {


                                comment_container.innerHTML = "";

                                comment.forEach((comment) => {

                                    let html = `
                                            <div class="comment_container">
                                                <a href="${profile_link.replace(':name', comment.user.name)}#post-${comment.post_id}">
                                                    <img src="${user_comment_profile_img.replace("id", comment.user.user_profile.profile_img)}" alt="">
                                                </a>
                                                <div class = "comment_details">
                                                    <a href="${the_profile.replace(':name', comment.user.name)}" class="name">${comment.user.fullname}</a>
                                                    <div class = "comment">${comment.comments}</div>

                                                </div>
                                            </div



                                        `;
                                    comment_container.insertAdjacentHTML("beforeend", html);

                                })


                                com.previousElementSibling.previousElementSibling.previousElementSibling.innerHTML =
                                    comment_count + " Comments";


                            } else {
                                com.previousElementSibling.previousElementSibling.previousElementSibling.innerHTML =
                                    comment_count + " Comments";

                                comment_container.innerHTML = "";


                                let html = `
                                            <div class="comment_container">
                                                No Comment
                                            </div



                                        `;
                                comment_container.innerHTML = html;
                            }
                        }

                    }


                })
                .catch(err => console.error(err));
        }

        document.querySelectorAll(".post_box").forEach((post) => {
            show_comment(post.dataset.post_id)
        })
    </script>
    <!-- End Script For Add Comment In Post -->

    <!-- Start Script For Delete Post -->

    <script>
        document.querySelectorAll('.delete').forEach(el => {
            el.addEventListener('click', function() {
                if (!confirm('Are you sure?')) return;

                let postId = this.dataset.id;
                let url = "{{ route('users.posts.delete', ':id') }}";

                fetch(url.replace(":id", postId), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            this.closest('li').parentElement.parentElement.parentElement.parentElement
                                .parentElement.remove();
                        } else {
                            alert('Error deleting post');
                        }
                    });
            });
        });
    </script>

    <!-- End Script For Delete Post -->


    <!-- Start Script For Save Posts-->
    <script>
        let saved = document.querySelectorAll(".post_actions .right .save");
        let saveUrl = "{{ route('posts.save', ':id') }}";


        saved.forEach((save) => {
            save.addEventListener("click", function() {

                save.classList.toggle("red");
                save.classList.toggle("animate-up");
                save.classList.toggle("animate-down");


                save_post(save.dataset.post_id);

            })
        })

        function save_post(id) {
            let save_url = saveUrl.replace(':id', id);

            fetch(save_url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },

                }).then(res => res.json())
                .catch(err => console.error(err));
        }
    </script>
    <!-- End Script For Save Posts -->



@endsection

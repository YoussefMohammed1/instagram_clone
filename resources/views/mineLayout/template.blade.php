<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'unknown')</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=diversity_3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>



    @if (Auth::user()->role === 'admin')
        @include('mineLayout.admin_navbar.navbar')
    @else
        @include('mineLayout.user_navbar.navbar')
    @endif

    <div class="container content">
        @yield('content')
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>




    <script>
        let notification_url = "{{ route('notification.fetch', auth()->user()->id) }}";
        let profilePostsRoute = "{{ route('profile.posts', ':name') }}";
        let notifications = document.querySelector(".notifications");
        let notification_count = document.querySelector("span.notification_count");
        let img_profile = "{{ asset('users/id') }}"

        if (document.body.contains(notifications)) {


            setInterval(() => {

                fetch_notifications()


            }, 5000);



        }

        function fetch_notifications() {

            fetch(notification_url, {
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

                    notifications.innerHTML = "";

                    data.forEach(d => {
                        let html = `
                                        <div class="notification_box" data-post_id = ${d.post_id}>
                                            <a href="${profilePostsRoute.replace(':name', d.name)}#post-${d.post_id}">
                                                <img src="${img_profile.replace("id", d.profile_img)}" alt="">
                                                <span class="name">${d["fullname"]}</span> Mentioned You In This Post
                                            </a>
                                        </div>
                                    `;
                        notifications.insertAdjacentHTML("beforeend", html);
                    });


                    if (data.length != 0) {
                        notification_count.style.display = "grid";
                        notification_count.innerHTML = data.length;

                    }







                })
                .catch(err => console.error(err));
        }
    </script>


    @livewireScripts
</body>

</html>

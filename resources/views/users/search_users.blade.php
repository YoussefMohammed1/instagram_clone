<div class="search_box">
    <div class="container">
        <div class="search_header">
            <h5 class="search_title">Search</h5>
            <div class="close">X</div>
        </div>
        <input type="text" name="search" class="form-control search" placeholder="Search">
        <div class="result"></div>
    </div>
</div>




<script>

    let all_users = "{{ route('all_users') }}";
    let user_profile = "{{route('user.profile')}}"
    let search = document.querySelector(".search_box input.search");
    let result = document.querySelector(".search_box .result");

    let usersData = [];

    fetch(all_users, { method: 'GET', credentials: 'same-origin' })
        .then(res => res.json())
        .then(data => {
            usersData = data;
        });

    function show_users() {
        let query = search.value.trim().toLowerCase();

        if (query === "") {
            result.innerHTML = "";
            return;
        }

        result.innerHTML = "";

        usersData.forEach(user => {
            let fullname = user.fullname.toLowerCase();
            let baseUrl = "{{ asset('users') }}"; // يعيد المسار الكامل


            if (fullname.includes(query)) {
                let box = document.createElement("div");
                box.classList.add("box");

                let a = document.createElement("a");
                a.href =  user_profile + "/" + user.name;
                a.textContent = user.fullname;

                let img = document.createElement("img");
                img.src = baseUrl + "/" + user.user_profile.profile_img;

                img.alt = user.fullname;

                box.append(img);
                box.append(a);
                result.append(box);
            }
        });
    }

    search.addEventListener('input', show_users);

</script>


<!-- Start Create Post Box -->
<div class="create-container">
    <div class="create-box">
        <!-- Start The Head Of Post -->
        <div class="title-of-create">
            <h5 class = "text-center pt-3 pb-3">Create New Post</h5>
            <div class="move-btn">
                <div class="prev btn btn-secondary">Prev</div>
                <div class="share"></div>
            </div>
        </div>
        <!-- End The Head Of Post -->

        <!-- Start The Body Of Post -->
        <button class="btn btn-primary">Uploads</button>
        <div class="forms-of-post">
            <!-- Start The Image Of Post -->
            <div class="form-of-img">
                <img src="" alt="">
                <video src=""></video>
            </div>
            <!-- End The Image Of Post -->

            <!-- Start The Caption Of Post -->
            <div class="form-of-caption">
                <form action="{{ route("posts.store") }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="file" name="post_image[]" required multiple>

                    <div class = 'puplish-user'>
                        <img src = "{{asset("users/" . auth()->user()->userProfile->profile_img)}}">
                        <span>{{ auth()->user()->fullname }}</span>
                    </div>

                    <textarea name="description" class = "form-control" placeholder = "Write a caption"></textarea>
                    <textarea name="tags" style = "height: 40px; margin-top: 10px;" class = "form-control tags" placeholder = "Write a Tags"></textarea>
                    <div class="result"></div>
                    <div class="tags_name"></div>
                    <input type="submit" class = "btn btn-primary" name = "share" value="Share">
                </form>
            </div>
            <!-- End The Caption Of Post -->

        </div>

        <!-- End The Body Of Post -->

    </div>

    <div class="delete">X</div>
    <div class="discared-menu">
        <div class="head">
            If You Leave Your Post Will Remove
        </div>
        <div class="btns">
            <div class="discared">Discared</div>
            <div class="cancel">Cancel</div>
        </div>
    </div>
</div>
<!-- End Create Post Box -->



<script>
    let all_friends = "{{route('friend.all', auth()->id())}}";
    let tags = document.querySelector(".create-box .form-of-caption textarea.tags");
    let res = document.querySelector(".form-of-caption .result");
    let tags_name = document.querySelector(".create-box .form-of-caption .tags_name");


    let friendsData = [];

    // Fetch all friends from backend
    fetch(all_friends, { method: 'GET', credentials: 'same-origin' })
        .then(res => res.json())
        .then(data => {
            friendsData = data;
        });

    // Show autocomplete suggestions
    function show_friends() {
        let query = tags.value.trim().toLowerCase();

        if (query === "") {
            res.innerHTML = "";
            res.style.display = "none";
            return;
        }

        res.innerHTML = "";
        res.style.display = "block";

        friendsData.forEach(user => {
            let username = user.name.toLowerCase();
            let fullname = user.fullname || user.name;
            let baseUrl = "{{ asset('users') }}";

            if (username.includes(query)) {
                let box = document.createElement("div");
                box.classList.add("box");


                let img = document.createElement("img");

                img.src = baseUrl + "/" + user.user_profile.profile_img;


                let span = document.createElement("span");
                span.textContent = fullname;

                box.append(img);
                box.append(span);
                res.append(box);

                // عند الضغط على الاقتراح
                box.addEventListener("click", () => {
                    // منع تكرار نفس الشخص
                    let existing = Array.from(tags_name.querySelectorAll("input")).some(i => i.value === user.name);
                    if (existing) return;

                    let div = document.createElement("div");
                    div.classList.add("cont");


                    let input = document.createElement("input");
                    input.type = "hidden"; // يخزن للـ form
                    input.name = "t_name[]";
                    input.value = user.name; // username للـ backend

                    let spanName = document.createElement("span");
                    spanName.textContent = fullname; // full name للعرض
                    spanName.style.marginRight = "5px";

                    let spanClose = document.createElement("span");
                    spanClose.textContent = "X";
                    spanClose.style.cursor = "pointer";
                    spanClose.style.color = "#f00";

                    spanClose.addEventListener("click", () => {
                        div.remove();
                    });

                    div.append(input);
                    div.append(spanName);
                    div.append(spanClose);
                    tags_name.append(div);

                    res.innerHTML = "";
                    res.style.display = "none";
                    tags.value = "";
                });
            }
        });
    }

    tags.addEventListener('input', show_friends);
</script>

import { create } from "lodash";
import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

let login_sign_container = document.querySelector(".login_sign");
let login_sign_spans = document.querySelectorAll(".login_sign span");
let move = document.querySelector(".move");

if (document.body.contains(login_sign_container)) {
    login_sign_spans.forEach((span) => {
        span.addEventListener("click", function () {
            login_sign_spans.forEach((span) => {
                span.classList.remove("selected");
            });
            this.classList.add("selected");

            if (this.innerHTML == "Login") {
                login_sign_spans.forEach((span) => {
                    span.style.color = "#b8b8b8";
                })
                this.style.color = "#337AB7";
            } else {

                login_sign_spans.forEach((span) => {
                    span.style.color = "#b8b8b8";
                })
                this.style.color = "#5cb85c";
            }

            if (this.dataset.log == "login") {
                move.style =
                    "transform: translateX(0%); background-color: #337AB7";
            } else {
                move.style =
                    "transform: translateX(-100%); background-color: #5cb85c";
            }
        });
    });
}

//------------------------------------------

let inputPassword = document.querySelector(".add_member .input-password");

if (document.body.contains(inputPassword)) {
    let showPassBtn = document.querySelector(".show-pass");

    showPassBtn.addEventListener("click", function () {
        if (inputPassword.type == "password") {
            inputPassword.type = "text";
        } else {
            inputPassword.type = "password";
        }
    });
}

// -----------------------------------------

let informationBtn = document.querySelectorAll(".info-btn button");
let informationForms = document.querySelectorAll("form");

informationBtn.forEach((btn) => {
    btn.addEventListener("click", (e) => {
        informationForms.forEach((form) => {
            form.style.display = "none";
        });

        document.querySelector(
            "form." + e.currentTarget.dataset.info,
        ).style.display = "block";
    });
});

//---------------------------------------------------
// User Js
// make the search link is active or choosenn

let nav_links = document.querySelectorAll(" nav button span:first-child");

nav_links.forEach((link) => {
    link.addEventListener("click", function () {
        if (link.classList.contains("search")) {
            this.classList.add("choosen");
        }
    });
});

// make the close button exist in the search link work
if (
    document.body.contains(
        document.querySelector(".search_box .search_header .close"),
    )
) {
    document
        .querySelector(".search_box .search_header .close")
        .addEventListener("click", function () {
            document.querySelector(".search_box").style.transitionDelay = "0s";
            document.querySelector("span.search").classList.remove("choosen");
        });
}

const create_btn = document.querySelector(".create");
const create_container = document.querySelector(" .create-container");
const close_create = document.querySelector(" .create-container .delete");
const discared_menu = document.querySelector(
    " .create-container .discared-menu",
);
const discared_menu_btns = document.querySelectorAll(
    " .create-container .discared-menu .btns div",
);

const select_from_computer_btn = document.querySelector(
    " .create-container button",
);
let img_file = document.querySelector(
    ".create-container form input[type='file']",
);
let img_of_post = document.querySelector(".create-container .form-of-img img");
let video_of_post = document.querySelector(
    ".create-container .form-of-img video",
);
const move_btns = document.querySelector(
    " .create-container .title-of-create .move-btn",
);
const move_btns_div = document.querySelectorAll(
    " .create-container .title-of-create .move-btn div",
);
const form_of_caption = document.querySelector(" .form-of-caption form");

if (document.body.contains(create_btn)) {
    create_btn.addEventListener("click", (e) => {
        e.preventDefault();
        create_container.style.transform = "rotateY(0deg)";
    });

    close_create.addEventListener("click", () => {
        if (img_file.value !== "") {
            discared_menu.style.display = "block";
        } else {
            create_container.style.transform = "rotateY(90deg)";
            resetCreate();
        }
    });

    // أزرار discard menu
    discared_menu_btns.forEach((btn) => {
        btn.addEventListener("click", (e) => {
            if (btn.classList.contains("discared")) {
                create_container.style.transform = "rotateY(90deg)";
                resetCreate();
            }
            discared_menu.style.display = "none";
        });
    });

    select_from_computer_btn.onclick = () => img_file.click();

    img_file.onchange = () => {
        if (img_file.files && img_file.files[0]) {
            const file = img_file.files[0];
            const reader = new FileReader();

            reader.onload = (e) => {
                if (file.type === "video/mp4") {
                    video_of_post.style.display = "block";
                    video_of_post.src = e.target.result;
                    img_of_post.style.display = "none";
                } else {
                    img_of_post.style.display = "block";
                    img_of_post.src = e.target.result;
                    video_of_post.style.display = "none";
                }
                select_from_computer_btn.style.display = "none";
                form_of_caption.style.display = "block";
                move_btns.style.display = "flex";
            };

            reader.readAsDataURL(file);
        }
    };

    move_btns_div.forEach((btn) => {
        btn.addEventListener("click", () => {
            if (btn.classList.contains("prev")) {
                discared_menu.style.display = "block";
            }
        });
    });

    function resetCreate() {
        img_file.value = "";
        img_of_post.src = "";
        video_of_post.src = "";
        img_of_post.style.display = "none";
        video_of_post.style.display = "none";
        form_of_caption.style.display = "none";
        move_btns.style.display = "none";
        select_from_computer_btn.style.display = "block";
        discared_menu.style.display = "none";
    }
}

// user profiel qr
let qr = document.querySelector(".profile .profile-info .info .name i.qr");
if (document.body.contains(qr)) {
    qr.addEventListener("click", function () {
        document.querySelector(".qrcode-container").style.display = "block";
    });

    // user profile close qr
    document
        .querySelector(
            ".profile .profile-info .qrcode-container .qrcode .close",
        )
        .addEventListener("click", function () {
            document.querySelector(".qrcode-container").style.display = "none";
        });
}



// user post type
let post_type = document.querySelectorAll(".post-type div");
let profile_content = document.querySelectorAll(".profile .cont div");
let type_of_posts = document.querySelector(".post-type");

if(document.body.contains(type_of_posts)) {


    if (window.sessionStorage.getItem("post_type")) {
        post_type.forEach((type) => {
            type.classList.remove("active");
        });

        document
            .querySelector(
                `[data-type = ${window.sessionStorage.getItem("post_type")}]`,
            )
            .classList.add("active");

        profile_content.forEach((content) => {
            content.style.display = "none";
        });

        document.querySelector(
            "." + window.sessionStorage.getItem("post_type"),
        ).style.display = "grid";
    }

    post_type.forEach((post) => {
        if (document.body.contains(post)) {
            post.addEventListener("click", function (e) {
                post_type.forEach((post) => {
                    post.classList.remove("active");
                });
                this.classList.add("active");
                profile_content.forEach((content) => {
                    content.classList.remove("active");
                    content.style.display = "none";
                });

                window.sessionStorage.setItem(
                    "post_type",
                    e.currentTarget.dataset.type,
                );
                document
                    .querySelector("." + e.currentTarget.dataset.type)
                    .classList.add("active");
                document.querySelector(
                    "." + e.currentTarget.dataset.type,
                ).style.display = "grid";
            });
        }
    });





}


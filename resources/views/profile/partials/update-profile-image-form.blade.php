<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Image Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update your profile image.') }}
        </p>
    </header>

    <form method="POST"
        action="{{ route('profile.image.update') }}"
        enctype="multipart/form-data"
        class="mt-6 space-y-6">

        @csrf
        @method('patch')

        <div style="display: flex;justify-content: space-between;align-items: center;" class="edit_profile_img">
            @if ($user->userProfile && $user->userProfile->profile_img)
                <img src="{{ asset('users/' . $user->userProfile->profile_img) }}"
                     class="w-24 h-24 rounded-full mb-3">
            @endif

            <div class="btn btn-secondary change_img_btn" style="background: #4CAF50;width: fit-content;padding: 10px;border-radius: 10px;font-weight: bold; cursor:pointer">Change Profile Image</div>

            <input type="file" name="image" class="block mt-2 change_img" style="display: none">

            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>
                {{ __('Save Image') }}
            </x-primary-button>
        </div>
    </form>
</section>


<script>
    let chang_profile_img_btn = document.querySelector(".change_img_btn");

    if(document.body.contains(chang_profile_img_btn)) {
        chang_profile_img_btn.addEventListener("click", function() {
            document.querySelector(".change_img").click();
        })
    }
</script>

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Info') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update profile info.') }}
        </p>
    </header>

    <form method="POST"
        action="{{route("profile.info")}}"
        enctype="multipart/form-data"
        class="mt-6 space-y-6">

        @csrf
        @method('patch')

        <div>
            <x-input-label for="bio" :value="__('Bio')" />
            <x-text-input id="bio" name="bio" type="text" class="mt-1 block w-full" :value="old('bio', $user->userProfile->bio)" required autofocus autocomplete="bio" />
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div>
            <x-input-label for="gender" :value="__('Gender')" />

            <select id="gender" name="gender"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                <option value="">Select Gender</option>
                <option value="male" {{ old('gender', $user->userProfile->gender) == 'male' ? 'selected' : '' }}>
                    Male
                </option>
                <option value="female" {{ old('gender', $user->userProfile->gender) == 'female' ? 'selected' : '' }}>
                    Female
                </option>
            </select>

            <x-input-error class="mt-2" :messages="$errors->get('gender')" />
        </div>


        <div>
            <x-input-label for="mode" :value="__('Mode')" />

            <select id="mode" name="mode"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                <option value="">Select mode</option>
                <option value="light" {{ old('mode', $user->userProfile->mode) == 'light' ? 'selected' : '' }}>
                    Light
                </option>
                <option value="dark" {{ old('mode', $user->userProfile->mode) == 'dark' ? 'selected' : '' }}>
                    Dark
                </option>
            </select>

            <x-input-error class="mt-2" :messages="$errors->get('mode')" />
        </div>

        <div>
            <x-input-label for="privacy" :value="__('Privacy')" />

            <select id="privacy" name="privacy"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                <option value="">Select privacy</option>
                <option value="public" {{ old('privacy', $user->userProfile->privacy) == 'public' ? 'selected' : '' }}>
                    Public
                </option>
                <option value="private" {{ old('privacy', $user->userProfile->privacy) == 'private' ? 'selected' : '' }}>
                    Private
                </option>
            </select>

            <x-input-error class="mt-2" :messages="$errors->get('privacy')" />
        </div>


        <div class="flex items-center gap-4">
            <x-primary-button>
                {{ __('Save Info') }}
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

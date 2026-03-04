<x-guest-layout>
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative">

            <div class="p-4 rounded-lg login">
                @include('auth.login')
            </div>

            <div class="p-4 rounded-lg signup">
                @include('auth.register')
            </div>

        </div>
    </div>
</x-guest-layout>

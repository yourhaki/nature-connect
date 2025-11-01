<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Edit Profile</x-slot:pageTitle>
    <section class="flex items-center justify-center h-[85.9dvh]">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('user.profile.update', $user->id) }}" method="POST" enctype="multipart/form-data"
            id="uploadForm" class="flex flex-col items-start gap-5 border border-black rounded-xl p-5 shadow-lg">
            <h1 class="text-3xl font-bold tracking-wide text-green-400">Edit your profile</h1>
            @csrf
            @method('PUT')
            <article class="flex items-center justify-center flex-col gap-3 w-full">
                <img id="previewImage"
                    src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('./assets/image-placeholder.png') }}"
                    alt="Profile Picture" class="object-cover rounded-full w-32 h-32 border-2 border-green-300">
                <input type="file" hidden name="profile_picture" id="fileInput" accept=".jpg, .jpeg, .png">
                <x-button title="Upload Image" type="button" className="!w-fit"
                    onclick="document.getElementById('fileInput').click();" />
            </article>

            <article class="flex items-center gap-x-2 w-full">
                <x-input-text title="First Name" name="firstName" value="{{ $user->first_name }}"
                    placeholder="Enter your first name." />
                <x-input-text title="Last Name" name="lastName" value="{{ $user->last_name }}"
                    placeholder="Enter your last name." />
            </article>

            <article class="flex items-center gap-x-2">
                <x-input-date value="{{ $user->birthdate }}" title="Birthdate" name="birthdate" />
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium">Gender</label>
                    <select required name="gender"
                        class="border border-black/20 text-sm rounded-lg p-2 outline-none min-w-80">
                        <option disabled selected>-- Choose your gender --</option>
                        <option value="male" @selected($user->gender == 'male')>Male</option>
                        <option value="female" @selected($user->gender == 'female')>Female</option>
                    </select>
                </div>
            </article>

            <x-input-text title="Email Address" name="email" placeholder="Enter your email address."
                value="{{ $user->email }}" />
            <article class="flex items-center gap-x-2">
                <x-input-password :required="false" title="Password" name="password"
                    placeholder="Enter your password." />
                <x-input-password :required="false" title="Confirm Password" name="confirmPassword"
                    placeholder="Enter your confirm password." />
            </article>
            <x-button title="Update"></x-button>
            <a class="text-light-300 bg-red-700 px-4 py-2 rounded-xl text-sm font-medium tracking-wide w-full cursor-pointer active:scale-95 duration-200 text-center"
                href="{{ route('user.profile') }}">Cancel</a>
        </form>
    </section>
    <script>
        document.getElementById('fileInput').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('previewImage');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-user-layout>

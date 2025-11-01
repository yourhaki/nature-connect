<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Create Group</x-slot:pageTitle>
    <section class="p-5 flex items-center flex-col gap-10 ">
        <h1 class="text-3xl text-green-400 font-bold w-full">Create Group</h1>
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 text-sm rounded p-3 mb-4 w-fit mx-auto text-center">
                {{ $errors->first() }}
            </div>
        @endif
        <div class="w-full flex items-center justify-center">
            <form action="{{ route('user.group.register') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <article class="flex items-end flex-col gap-3">
                    <img src="{{ asset('./assets/image-placeholder.png') }}" alt="Cover Photo Preview"
                        class="object-cover h-64 w-full bg-center rounded-lg" id="cover_photo_preview">
                    <input type="file" name="cover_photo" hidden id="cover_photo_file" accept="image/*">
                    <x-button type="button" title="Upload cover photo" className="!w-fit" onclick="document.getElementById('cover_photo_file').click();" />
                </article>

                <div class="min-w-[30dvw] mt-10 space-y-4">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <article class="flex items-center gap-5 ">
                        <x-input-text title="Name" name="name" placeholder="Enter a name for your group..."  value="{{ old('name') }}" />
                        <x-input-text title="No. of Members" name="max_member_count" type="number" placeholder="10" value="{{ old(key: 'max_member_count') }}"/>
                    </article>
                    <article class="flex flex-col gap-2 w-full">
                        <label class="text-sm font-medium">Description</label>
                        <textarea placeholder="Enter a description of your page..." rows="5"
                            class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full resize-none" name="description">{{ old('description') }}</textarea>
                    </article>
                    <x-button title="Create a group" />
                </div>
            </form>
        </div>
    </section>
</x-user-layout>

<script>
    document.getElementById('cover_photo_file').addEventListener('change', function(event) {
        const [file] = event.target.files;

        if (file) {
            document.getElementById('cover_photo_preview').src = URL.createObjectURL(file);
        }
    })
</script>

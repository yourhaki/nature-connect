<x-owner-page-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Edit Activity</x-slot:pageTitle>
    <x-slot:groupId>{{ $group->id }}</x-slot:groupId>
    <x-slot:groupName>{{ $group->name }}</x-slot:groupName>

    <section class="p-5 w-full space-y-10">
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul class="list-disc pl-5 text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h1 class="text-3xl text-green-400 font-bold">Edit Activity</h1>

        <form action="{{ route('user.group.own.activity.update', [$group->id, $activity->id]) }}" method="POST" class="w-full flex items-start justify-between gap-10" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="user_id" value="{{ $group->user_id }}">
            <input type="hidden" name="group_id" value="{{ $group->id }}">

            <aside class="w-full space-y-5">
                <x-input-text title="Title" name="title" placeholder="Enter title for your activity..." value="{{ old('title', $activity->title) }}"/>

                <article class="flex flex-col gap-2 w-full">
                    <label class="text-sm font-medium">Description</label>
                    <textarea name="description" rows="5" placeholder="Enter a description of your activity..." class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full resize-none">{{ old('description', $activity->description) }}</textarea>
                </article>

                <article class="flex items-center justify-between gap-x-3 w-full">
                    <x-input-text type="time" title="Start Time" name="start_time" value="{{ old('start_time', $activity->start_time) }}"/>
                    <x-input-text type="time" title="End Time" name="end_time" value="{{ old('end_time', $activity->end_time) }}"/>
                </article>

                <article class="flex items-center justify-between gap-x-3 w-full">
                    <x-input-date title="Date" name="date" value="{{ old('date', $activity->date) }}" />
                    <x-input-text title="Maximum Volunteers" name="max_volunteer_count" type="number" placeholder="10" value="{{ old('max_volunteer_count', $activity->max_volunteer_count) }}"/>
                </article>

                <x-input-text title="Location" name="location" placeholder="Enter the location of your activity..." value="{{ old('location', $activity->location) }}"/>

                <x-button title="Update activity"/>
            </aside>

            <aside class="w-full">
                <article class="flex items-end flex-col justify-between gap-5">
                    <img id="coverPhotoPreview" src="{{ $activity->cover_photo ? asset('storage/' . $activity->cover_photo) : asset('./assets/image-placeholder.png') }}" alt="Cover Photo Preview" class="object-cover h-64 w-full bg-center rounded-lg shadow-lg">
                    <input id="coverPhotoInput" type="file" name="cover_photo" hidden accept=".jpeg, .png, .jpg">
                    <x-button title="Upload Cover Photo" type="button" className="!w-fit" onclick="document.getElementById('coverPhotoInput').click();"/>
                </article>

                <article id="bring-items" class="flex flex-col gap-4 mt-5">
                    <label class="text-sm font-medium">What to Bring</label>
                    @php
                        $items = old('what_to_bring', is_array($activity->what_to_bring) ? $activity->what_to_bring : json_decode($activity->what_to_bring, true));
                    @endphp

                    @if(!empty($items))
                        @foreach($items as $item)
                            <div class="flex items-center gap-2">
                                <input type="text" name="what_to_bring[]" class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full" value="{{ $item }}" />
                                <button type="button" onclick="addItem()" class="bg-green-400 text-white px-2 py-1 rounded cursor-pointer">+</button>
                            </div>
                        @endforeach
                    @else
                        <div class="flex items-center gap-2">
                            <input type="text" name="what_to_bring[]" class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full" placeholder="e.g., Gloves" />
                            <button type="button" onclick="addItem()" class="bg-green-400 text-white px-2 py-1 rounded cursor-pointer">+</button>
                        </div>
                    @endif
                </article>
            </aside>
        </form>
    </section>

    <script>
        function addItem() {
            const container = document.getElementById('bring-items');
            const wrapper = document.createElement('div');
            wrapper.classList.add('flex', 'items-center', 'gap-2');

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'what_to_bring[]';
            input.placeholder = 'e.g., Water Bottle';
            input.className = 'border border-black/20 text-sm rounded-lg p-2 outline-none w-full';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.innerText = '-';
            removeBtn.className = 'bg-red-500 text-white px-2 py-1 rounded cursor-pointer';
            removeBtn.onclick = () => wrapper.remove();

            wrapper.appendChild(input);
            wrapper.appendChild(removeBtn);
            container.appendChild(wrapper);
        }

        document.getElementById('coverPhotoInput').addEventListener('change', function(event) {
            const [file] = event.target.files;
            if (file) {
                document.getElementById('coverPhotoPreview').src = URL.createObjectURL(file);
            }
        });
    </script>
</x-owner-page-layout>

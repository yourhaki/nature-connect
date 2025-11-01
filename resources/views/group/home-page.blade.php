<x-owner-page-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Page</x-slot:pageTitle>
    <x-slot:groupId>{{ $group->id }}</x-slot:groupId>
    <x-slot:groupName>{{ $group->name }}</x-slot:groupName>

    <section class="p-5 flex flex-col w-full space-y-4">
        <img src="{{ $group->cover_image ? asset('storage/' . $group->cover_image) : asset('./assets/image-placeholder.png')}}" alt="Cover Photo" class="w-full h-96 shadow-xl object-cover object-center rounded-lg">
        <a href="{{ route('user.group.own.activity', $group->id) }}" class="self-end"><x-button title="Add new activity" className="!w-fit"/></a>
        <div class="flex gap-5 flex-wrap">
            @if(!$activities->isEmpty())
                @foreach ($activities as $activity)
                @php
                    $now = \Carbon\Carbon::now();
                    $startDateTime = \Carbon\Carbon::parse($activity->date . ' ' . $activity->start_time);
                    $endDateTime = \Carbon\Carbon::parse($activity->date . ' ' . $activity->end_time);

                    if ($now->lt($startDateTime)) {
                        $status = 'Not started';
                    } elseif ($now->between($startDateTime, $endDateTime)) {
                        $status = 'Ongoing';
                    } else {
                        $status = 'Done';
                    }
                @endphp
                    <article class="p-4 rounded-lg border border-black/30 w-96 flex flex-col gap-3 duration-200">
                        <h1 class="text-2xl font-bold text-green-400 flex items-center justify-between">{{ $activity->title }}</h1>
                        <p class="text-sm italic text-justify">{{ $activity->description }}</p>
                        <p class="text-sm"><strong>Location: </strong>{{ $activity->location }}</p>
                        <p class="text-sm"><strong>Event Date: </strong>{{ \Carbon\Carbon::parse($activity->date )->format('F j, Y') }}</p>
                        <p class="text-sm"><strong>Duration: </strong>{{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->end_time)->format('g:i A') }}</p>
                        <p class="text-sm"><strong>Status: </strong>{{ $status }}</p>
                        <a href="{{ route('user.group.own.activity.edit', [$group->id, $activity->id]) }}" class="mt-auto">
                            <x-button title="Edit" />
                        <a/>
                        <form id="delete-form-{{ $activity->id }}" action="{{ route('user.group.own.activity.delete', [$group->id, $activity->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-button title="Delete Activity" className="!bg-red-600" onclick="confirmDelete(event, {{ $activity->id }})"/>
                        </form>
                    </article>
                @endforeach
            @else
                <h1 class="text-lg font-bold text-shadow-red-600">No activity yet.</h1>
            @endif
        </div>
    </section>
    <script>
        function confirmDelete(event, activityId) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + activityId).submit();
                }
            });
        }
    </script>
</x-owner-page-layout>
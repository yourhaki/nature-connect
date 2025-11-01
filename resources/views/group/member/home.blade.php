<x-group-page-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>{{ $group->name}}</x-slot:pageTitle>
    <x-slot:groupId>{{ $group->id }}</x-slot:groupId>
    <section class="p-5 w-full">
        <img src="{{ $group->cover_image ? asset('storage/' . $group->cover_image) : asset('./assets/image-placeholder.png')}}" alt="Cover Photo" class="w-full h-96 object-cover object-center rounded-lg">

        <form method="GET" class="flex items-center justify-between w-full mt-5">
            <h1 class="text-2xl font-bold tracking-wide text-green-400 w-fit">Activities to {{ $group->name }}</h1>
            <x-input-text title="" name="search" className="!w-72 self-end" placeholder="Search location or title..."/>
        </form>
        <div class="flex items-stretch gap-5 flex-wrap mt-5">
            @if(!$activities->isEmpty())
                @foreach ($activities as $activity)
                    <article class="p-4 rounded-lg border border-black/30 w-96 hover:scale-95 duration-200 flex flex-col gap-3">
                        <h1 class="text-2xl font-bold text-green-400 flex items-center justify-between">{{ $activity->title }}</h1>
                        <p class="text-sm italic text-justify">{{ $activity->description }}</p>
                        <p class="text-sm"><strong>Location: </strong>{{ $activity->location }}</p>
                        <p class="text-sm"><strong>Date: </strong>{{ \Carbon\Carbon::parse($activity->date)->format('F j, Y') }}</p>
                        <a href="{{ route('user.activity', $activity->id) }}" class="mt-auto">
                            <x-button title="Register"/>
                        </a>
                    </article>
                @endforeach
            @else
                <h1 class="text-lg font-bold text-shadow-red-600">No activity yet.</h1>
            @endif
        </div>
    </section>
</x-group-page-layout>
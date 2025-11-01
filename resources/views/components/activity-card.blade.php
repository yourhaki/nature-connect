@props(['title', 'date', 'description', 'location', 'activityId'])

<article class="p-4 rounded-lg border border-black/30 flex flex-col gap-3 w-full">
    <h1 class="text-2xl font-bold text-green-400 flex items-center justify-between"> {{ $title }} <span class="italic text-sm font-medium text-black"> {{ \Carbon\Carbon::parse($date)->format('F j, Y') }} </span></h1>
    <p class="text-sm italic text-justify">{{ $description }}</p>
    <p class="text-sm"><strong>Location: </strong>{{ $location }}</p>
    <a class="mt-auto" href="{{ route('user.activity', $activityId) }}"><x-button title="Register" /></a>
</article>

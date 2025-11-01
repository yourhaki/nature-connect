@props(['title', 'date'])


<article class=" p-5 rounded-lg bg-white shadow-lg w-full flex items-start justify-between">
    <div class="space-y-1">
        <h1 class="text-lg text-green-400 font-bold">{{ $title }}</h1>
        <p class="text-xs"><strong>Event Date: </strong>{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</p>
    </div>
</article>

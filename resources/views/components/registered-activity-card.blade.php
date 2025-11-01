
@props(['title', 'date', 'start', 'end', 'description', 'location', 'dateRegistered'])

@php
    use Carbon\Carbon;

    $now = Carbon::now();
    $startDateTime = Carbon::parse($date . ' ' . $start);
    $endDateTime = Carbon::parse($date . ' ' . $end);

    if ($now->lt($startDateTime)) {
        $status = 'Not started';
    } elseif ($now->betweenIncluded($startDateTime, $endDateTime)) {
        $status = 'Ongoing';
    } else {
        $status = 'Done';
    }
@endphp

<article class="p-4 rounded-lg border border-black/30 min-w-96 space-y-3 hover:scale-95 duration-200 cursor-pointer h-full">
    <h1 class="text-2xl font-bold text-green-400 flex items-center justify-between gap-10"> {{ $title }} <span class="italic text-sm font-medium text-black min-w-20"> {{ Carbon::parse($date)->format('F j, Y') }} </span></h1>
    <p class="text-sm italic text-justify">{{ $description }}</p>
    <p class="text-sm"><strong>Location: </strong>{{ $location }}</p>
    <p class="text-sm"><strong>Date Registered: </strong>{{ Carbon::parse($dateRegistered)->format('F j, Y') }}</p>
    <p class="text-sm"><strong>Duration: </strong>{{ Carbon::createFromFormat('H:i:s', $start)->format('g:i A') }} - {{ Carbon::createFromFormat('H:i:s', $end)->format('g:i A') }}</p>
    <p class="text-sm"><strong>Event Date: </strong>{{ Carbon::parse($date)->format('F j, Y') }}</p>
    <p class="text-sm capitalize"><strong>Status: </strong>{{ $status }}</p>
</article>

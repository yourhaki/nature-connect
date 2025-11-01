<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Calendar</x-slot:pageTitle>
    <section class="p-5 flex justify-between">
        <h1 class="text-green-400 text-2xl font-bold">Always check your Calendar, {{ $user->first_name }} {{ $user->last_name }}!</h1>
        <form method="GET" action="{{ route('user.calendar') }}" class="mb-5">
            <input type="text" id="datepicker" name="date" onchange="this.form.submit()" class="border border-gray-300 rounded p-2" placeholder="Select a date" value="{{ request('date') }}">
        </form>
    </section>

    <section class="p-5 flex flex-col items-center gap-20">
        <a href="{{ route('user.calendar') }}"><x-button title="Activities" className="!w-96" /></a>
        <aside class="w-full grid grid-cols-4 gap-5 ">
            @if ($activities->isNotEmpty())
                @foreach ($activities as $activity)
                    <x-activity-card activityId="{{ $activity->id }}">
                        <x-slot:title>{{ $activity->title }}</x-slot:title>
                        <x-slot:date>{{ $activity->date }}</x-slot:date>
                        <x-slot:description>{{ $activity->description }}</x-slot:description>
                        <x-slot:location>{{ $activity->location }}</x-slot:location>
                    </x-activity-card>
                @endforeach
            @else
                <p>No activities for this date.</p>
            @endif
        </aside>
    </section>

    <script>
        flatpickr("#datepicker", {
            dateFormat: "Y-m-d",
            defaultDate: "{{ request('date') ?? now()->toDateString() }}"
        });
    </script>
    <x-back-dashboard/>
</x-user-layout>

<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Activities</x-slot:pageTitle>
    <section class="p-5">
        <h1 class="text-2xl font-bold text-green-400 ">Here are your Registered Activities</h1>
        <div class="mt-5 grid grid-cols-4 gap-5">
            @if (!$activities->isEmpty())
                @foreach ($activities as $registered)
                    <a href="{{ route('user.activity.track', $registered->id) }}">
                        <x-registered-activity-card>
                            <x-slot:title>{{ $registered->activity->title }}</x-slot:title>
                            <x-slot:date>{{ $registered->activity->date }}</x-slot:date>
                            <x-slot:description>{{ $registered->activity->description }}</x-slot:description>
                            <x-slot:location>{{ $registered->activity->location }}</x-slot:location>
                            <x-slot:start>{{ $registered->activity->start_time }}</x-slot:start>
                            <x-slot:end>{{ $registered->activity->end_time }}</x-slot:end>
                            <x-slot:dateRegistered>{{ $registered->created_at }}</x-slot:dateRegistered>
                        </x-registered-activity-card>
                    </a>
                @endforeach
            @else
                <h1 class="text-sm font-bold text-red-600 tracking-wide">No Registered Activities.</h1>
            @endif
        </div>
    </section>
    <x-back-dashboard/>
</x-user-layout>

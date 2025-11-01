<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Dashboard</x-slot:pageTitle>
    <section class="px-14 py-8 space-y-5">
        <h1 class="text-green-400 text-4xl font-black">Welcome to Dashboard!</h1>
        <aside class="flex items-start gap-5">
            <article class="p-6 rounded-lg border border-black/30 w-fit flex items-start gap-4 min-h-60">
                <div class="flex flex-col items-center gap-2">
                    <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('./assets/image-placeholder.png') }}"
                        alt="Profile Picture" class="object-cover rounded-full w-32 h-32 border-2 border-green-300">
                    <p class="text-sm"><strong>ID: </strong>{{ $user->id }}</p>
                </div>

                <div>
                    <h1 class="text-lg font-medium text-green-400">Hi, {{ $user->first_name }} {{ $user->last_name }}!</h1>
                    <p class="text-xs font-medium text-green-400">Track your progress this week.</p>
                    <a href="{{ route('user.profile') }}"><x-button title="View Profile" className="mt-5" /></a>
                </div>
            </article>

            <article class="p-6 rounded-lg border border-black/30 w-fit flex items-start gap-4 min-h-60">
                <div class="flex items-center flex-col gap-5 w-64 border-2 border-green-400 p-5 rounded-lg">
                    <x-button title="Certificate" />
                    <h1 class="text-5xl font-black text-green-400">{{ $totalCertificates }}</h1>
                    <a href="{{ route('user.certificates') }}" class="text-green-400 text-sm font-medium hover:underline">View Certificates</a>
                </div>

                <div class="flex items-center flex-col gap-5 w-64 border-2 border-green-400 p-5 rounded-lg">
                    <x-button title="Activities" />
                    <h1 class="text-5xl font-black text-green-400">{{ $totalActivities }}</h1>
                    <a href="{{ route('user.activities') }}"
                        class="text-green-400 text-sm font-medium hover:underline">View Activities</a>
                </div>

                <div class="flex items-center flex-col gap-5 w-64 border-2 border-green-400 p-5 rounded-lg">
                    <x-button title="Calendar" />
                    <h1 class="text-5xl font-black text-green-400">{{ \Carbon\Carbon::parse(now())->format('d') }}</h1>
                    <p class="text-green-400 text-sm font-medium hover:underline">
                        {{ \Carbon\Carbon::parse(now())->format('F') }}</p>
                </div>

                <div class="flex items-center flex-col gap-5 w-64 border-2 border-green-400 p-5 rounded-lg">
                    <x-button title="Groups" />
                    <h1 class="text-5xl font-black text-green-400">{{ $totalGroups }}</h1>
                    <a href="{{ route('user.group') }}" class="text-green-400 text-sm font-medium hover:underline">View Groups</a>
                </div>
            </article>
        </aside>
        <h1 class="text-lg font-bold text-green-400">Upcoming Activities</h1>
        <div class="flex gap-5">
            @if(!$upcomingActivities->isEmpty())
                @foreach ($upcomingActivities as $registered)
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
                <h1 class="text-red-500 font-semibold">No upcoming activities available.</h1>
            @endif
        </div>
    </section>
</x-user-layout>
